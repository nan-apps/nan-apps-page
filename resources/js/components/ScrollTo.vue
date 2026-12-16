<template>
	<div></div>
</template>

<script>
export default {
	props: ['target'],
	mounted() {
		document.querySelector(this.target)?.scrollIntoView({ behavior: 'smooth' });
	},
};
</script>
