<template>
	<section class="contact section">
		<div class="section-inner">

			<router-link to="/">
				<section-icon title="Cerrar contacto" icon="close" />
			</router-link>

			<h2 class="heading">Contacto</h2>
			<div class="content column">

				<form class="form-horizontal" @submit.prevent="submit" @focusout="check" @input="recheck">

					<div class="form-group has-feedback" :class="stateClass('email')">
						<label for="contact_email" class="col-md-1 control-label"><i class="fa fa-envelope-square"></i></label>
						<div class="col-md-11">
							<input id="contact_email" v-model.trim="form.email" name="email" type="email" required maxlength="255" autocomplete="email" class="form-control" placeholder="Email" aria-label="Email">
							<span class="form-control-feedback"><i :class="stateIcon('email')"></i></span>
						</div>
					</div>

					<div class="form-group has-feedback" :class="stateClass('name')">
						<label for="contact_name" class="col-md-1 control-label"><i class="fa fa-user"></i></label>
						<div class="col-md-11">
							<input id="contact_name" v-model.trim="form.name" name="name" type="text" required maxlength="255" autocomplete="name" class="form-control" placeholder="Nombre" aria-label="Nombre">
							<span class="form-control-feedback"><i :class="stateIcon('name')"></i></span>
						</div>
					</div>

					<!-- Trampa para bots: una persona no lo ve, y si llega completo el servidor descarta el mensaje -->
					<div class="contact-url" aria-hidden="true">
						<input v-model="form.url" name="url" type="text" tabindex="-1" autocomplete="off" placeholder="Url">
					</div>

					<div class="form-group has-feedback" :class="stateClass('message')">
						<label for="contact_message" class="col-md-1 control-label"><i class="fa fa-pencil"></i></label>
						<div class="col-md-11">
							<textarea id="contact_message" v-model.trim="form.message" name="message" required maxlength="5000" class="form-control" rows="6" placeholder="Consulta" aria-label="Consulta"></textarea>
							<span v-show="valid.message === false" class="help-block">
								<small><i class="fa fa-exclamation-triangle"></i> Ingrese su consulta</small>
							</span>
						</div>
					</div>

					<div v-if="status" class="row">
						<div class="col-md-12">
							<div class="form-group alert" :class="alert.class" role="status">
								<i class="fa" :class="alert.icon"></i> {{ alert.text }}
							</div>
						</div>
					</div>

					<div class="row">
						<div class="col-md-12">
							<button type="submit" class="btn btn-cta-primary pull-right" :disabled="status === 'sending' || status === 'sent'">
								<i class="fa fa-paper-plane"></i> Enviar
							</button>
						</div>
					</div>
					<div class="row">
						<div class="col-md-12">
							<p class="text-right">Ó escribime a <a :href="`mailto:${email}`">{{ email }}</a></p>
						</div>
					</div>

				</form>

			</div>
		</div>
	</section>
</template>

<script>
import { sendContactMessage } from '../services';
import SectionIcon from './SectionIcon.vue';

export default {
	components: { SectionIcon },
	data() {
		return {
			form: { email: '', name: '', message: '', url: '' },
			valid: { email: null, name: null, message: null },
			status: null, // null | sending | sent | error
		};
	},
	computed: {
		email() {
			return this.$store.state.attributes.email;
		},
		alert() {
			return {
				sending: { class: 'alert-info', icon: 'fa-refresh fa-spin', text: 'Estamos enviando tu contacto' },
				sent: { class: 'alert-success', icon: 'fa-check', text: 'Gracias por contactarte, ni bien pueda te respondo. Saludos!' },
				error: { class: 'alert-danger', icon: 'fa-remove', text: `Hubo algun error al enviar el contacto, si podés volvé a intentar o escribime a ${this.email}` },
			}[this.status];
		},
	},
	mounted() {
		document.querySelector('#router-view')?.scrollIntoView({ behavior: 'smooth' });
	},
	beforeUnmount() {
		clearTimeout(this.timer);
	},
	methods: {
		check({ target }) {
			if (target.name in this.valid) {
				this.valid[target.name] = target.checkValidity();
			}
		},
		// Mientras se escribe solo se actualiza un campo que ya se había validado
		recheck(event) {
			if (this.valid[event.target.name] != null) {
				this.check(event);
			}
		},
		stateClass(field) {
			return { 'has-error': this.valid[field] === false, 'has-success': this.valid[field] === true };
		},
		stateIcon(field) {
			return { fa: true, 'fa-times': this.valid[field] === false, 'fa-check': this.valid[field] === true };
		},
		async submit() {
			this.status = 'sending';

			try {
				await sendContactMessage(this.form);
				this.status = 'sent';
				this.timer = setTimeout(() => this.$router.push('/'), 3000);
			} catch (error) {
				console.error(error);
				this.status = 'error';
			}
		},
	},
};
</script>

<style scoped>
.section-icon {
	cursor: pointer;
}

.contact-url {
	position: absolute;
	left: -9999px;
}
</style>
