<template>
	<section id="projects-section" class="projects section">

		<loading v-if="fetching_projects" />

		<div v-else class="section-inner">

			<section-icon icon="briefcase" />

			<h2 class="heading">Proyectos</h2>
			<div class="content">

				<filter-tags
					:fetching_data="fetching_tags"
					:tags="orderedTags"
					:active_filter_tag="active_filter_tag"
					@select="activateFilterTag" />

				<hr/>

				<project-item v-for="project in filteredProjects" :key="project.id" :project="project" />

			</div>
		</div>
	</section>
</template>

<script>
import { mapGetters, mapState } from 'vuex';
import FilterTags from './FilterTags.vue';
import ProjectItem from './ProjectItem.vue';
import Loading from './Loading.vue';
import SectionIcon from './SectionIcon.vue';

export default {
	components: { FilterTags, ProjectItem, Loading, SectionIcon },
	computed: {
		...mapState({
			active_filter_tag: (state) => state.projects.active_filter_tag,
			fetching_projects: (state) => state.projects.fetching_data,
			fetching_tags: (state) => state.projects.tags.fetching_data,
		}),
		...mapGetters(['filteredProjects', 'orderedTags']),
	},
	created() {
		this.$store.dispatch('LOAD_PROJECTS');
		this.$store.dispatch('LOAD_PROJECTS_TAGS');
	},
	methods: {
		activateFilterTag(tag_key) {
			this.$store.dispatch('CHANGE_ACTIVE_FILTER_TAG', { tag_key });
		},
	},
};
</script>
