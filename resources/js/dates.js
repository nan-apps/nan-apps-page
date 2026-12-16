// Años cumplidos desde una fecha "AAAA-MM-DD"
export function yearsSince(date, now = new Date()) {
    if (!date) return '';

    const [year, month, day] = date.slice(0, 10).split('-').map(Number);
    const alreadyPassed =
        now.getMonth() + 1 > month || (now.getMonth() + 1 === month && now.getDate() >= day);

    return now.getFullYear() - year - (alreadyPassed ? 0 : 1);
}
