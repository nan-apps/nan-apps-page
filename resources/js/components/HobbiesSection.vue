<template>
	<aside class="list hobbies aside section">

		<loading v-if="fetching" />

		<div v-else class="section-inner">

			<section-icon icon="bicycle" />

			<h2 class="heading">Intereses</h2>

			<div class="content">
				<ul class="list-unstyled">
					<li v-for="hobby in hobbies" :key="hobby.id">
						<i :class="`fa fa-${hobby.icon}`"></i>{{ ' ' }}
						<a v-if="hobby.link" target="_blank" rel="noopener" :href="hobby.link">{{ hobby.name }}</a>
						<span v-else>{{ hobby.name }}</span>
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
	props: ['hobbies', 'fetching'],
	components: { Loading, SectionIcon },
};
</script>
