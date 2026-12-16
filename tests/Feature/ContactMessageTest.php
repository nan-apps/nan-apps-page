<?php

namespace Tests\Feature;

use App\Mail\SendContact;
use App\Models\ContactMessage;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Exceptions;
use Illuminate\Support\Facades\Mail;
use PHPUnit\Framework\Attributes\DataProvider;
use RuntimeException;
use Tests\TestCase;

class ContactMessageTest extends TestCase
{
    use RefreshDatabase;

    private const URL = '/api/v1/contact_messages';

    protected function setUp(): void
    {
        parent::setUp();
        config(['mail.contact_to' => 'avisos@example.com']);
    }

    private function payload(array $overrides = []): array
    {
        return [...['name' => 'Ana', 'email' => 'ana@example.com', 'message' => 'Hola'], ...$overrides];
    }

    public function test_guarda_el_mensaje_y_envia_el_aviso(): void
    {
        Mail::fake();

        $this->postJson(self::URL, $this->payload())
            ->assertCreated()
            ->assertExactJson(['message' => 'created']);

        $this->assertDatabaseHas('contact_messages', $this->payload());
        Mail::assertSent(SendContact::class, fn ($mail) => $mail->hasTo('avisos@example.com')
            && $mail->hasReplyTo('ana@example.com'));
    }

    public function test_el_mail_muestra_el_mensaje_escapado(): void
    {
        $mail = new SendContact(new ContactMessage($this->payload(['message' => '<script>x</script>'])));

        $mail->assertSeeInHtml('Ana');
        $mail->assertSeeInHtml('<script>x</script>');
        $mail->assertDontSeeInHtml('<script>x</script>', false);
    }

    #[DataProvider('datosInvalidos')]
    public function test_rechaza_datos_invalidos(string $field, string $value): void
    {
        Mail::fake();

        $this->postJson(self::URL, $this->payload([$field => $value]))
            ->assertUnprocessable()
            ->assertJsonValidationErrors($field);

        $this->assertDatabaseEmpty('contact_messages');
        Mail::assertNothingSent();
    }

    public static function datosInvalidos(): array
    {
        return [
            'sin nombre' => ['name', ''],
            'email mal formado' => ['email', 'no-es-un-email'],
            'sin mensaje' => ['message', ''],
            'mensaje demasiado largo' => ['message', str_repeat('a', 5001)],
        ];
    }

    public function test_descarta_los_mensajes_de_bots(): void
    {
        Mail::fake();

        $this->postJson(self::URL, $this->payload(['url' => 'https://spam.example']))->assertCreated();

        $this->assertDatabaseEmpty('contact_messages');
        Mail::assertNothingSent();
    }

    public function test_si_falla_el_mail_el_mensaje_queda_guardado(): void
    {
        Exceptions::fake();
        Mail::shouldReceive('to')->once()->andThrow(new RuntimeException('SMTP caído'));

        $this->postJson(self::URL, $this->payload())->assertCreated();

        $this->assertDatabaseCount('contact_messages', 1);
        Exceptions::assertReported(RuntimeException::class);
    }

    public function test_limita_a_cinco_envios_por_minuto(): void
    {
        Mail::fake();

        for ($i = 0; $i < 5; $i++) {
            $this->postJson(self::URL, $this->payload())->assertCreated();
        }

        $this->postJson(self::URL, $this->payload())->assertTooManyRequests();
    }
}
