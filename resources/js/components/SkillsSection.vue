<template>
	<aside class="skills aside section">

		<loading v-if="fetching" />

		<div v-else class="section-inner">

			<section-icon icon="wrench" />

			<h2 class="heading">Conocimientos</h2>
			<div class="content">
				<p class="intro">{{ description }}</p>

				<div class="skillset">
					<div v-for="skill in skills" :key="skill.id" class="item">
						<h3 class="level-title">
							{{ skill.name }}
							<span class="small" v-html="skill.info"></span>
							<span v-if="skill.start_date" class="level-label">{{ yearsSince(skill.start_date) }} años</span>
						</h3>
						<div class="level-bar">
							<div class="level-bar-inner" :data-level="`${skill.level}%`"></div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</aside>
</template>

<script>
import { yearsSince } from '../dates';
import Loading from './Loading.vue';
import SectionIcon from './SectionIcon.vue';

export default {
	props: ['skills', 'fetching', 'description'],
	components: { Loading, SectionIcon },
	methods: { yearsSince },
};
</script>
