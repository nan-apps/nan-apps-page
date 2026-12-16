<template>
	<aside class="list partners aside section">

		<loading v-if="fetching" />

		<div v-else class="section-inner">

			<section-icon icon="heart" />

			<h2 class="heading">Equipo</h2>

			<div class="content">
				<ul class="list-unstyled">
					<li v-for="partner in partners" :key="partner.id">
						<i :class="`fa fa-${partner.icon}`"></i>{{ ' ' }}
						<a :title="partner.description" target="_blank" rel="noopener" :href="partner.link">{{ partner.name }}</a>
					</li>
				</ul>
			</div>
		</div>
	</aside>
</template>

<script>
import Loading from './Loading.vue';
import SectionIcon from './SectionIcon.vue';

export default {
	props: ['partners', 'fetching'],
	components: { Loading, SectionIcon },
};
</script>
