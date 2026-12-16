<template>
	<div class="app-container">
		<header-section :developer="attributes.developer" :title="attributes.title" />

		<div class="container sections-wrapper main-container">
			<div class="row">
				<div class="primary col-md-8 col-sm-12 col-xs-12">

					<div id="router-view">
						<router-view v-slot="{ Component }">
							<transition name="fade">
								<component :is="Component" />
							</transition>
						</router-view>
					</div>

					<about-section
						:fetching_attrs="fetching_attrs"
						:description="aboutMeDescription"
						:developer="attributes.developer" />

					<projects-section />

				</div>
				<div class="secondary col-md-4 col-sm-12 col-xs-12">

					<info-section
						:fetching_attrs="fetching_attrs"
						:email="attributes.email"
						:developer="attributes.developer"
						:location="attributes.location" />

					<skills-section
						:skills="skills.items"
						:fetching="fetching_attrs || skills.fetching_data"
						:description="skillsDescription" />

					<partners-section :partners="partners.items" :fetching="partners.fetching_data" />

					<hobbies-section :hobbies="hobbies.items" :fetching="hobbies.fetching_data" />

				</div>
			</div>
		</div>
	</div>
</template>

<script>
import { mapGetters, mapState } from 'vuex';
import HeaderSection from './HeaderSection.vue';
import AboutSection from './AboutSection.vue';
import ProjectsSection from './ProjectsSection.vue';
import InfoSection from './InfoSection.vue';
import SkillsSection from './SkillsSection.vue';
import PartnersSection from './PartnersSection.vue';
import HobbiesSection from './HobbiesSection.vue';

export default {
	components: {
		HeaderSection,
		AboutSection,
		ProjectsSection,
		InfoSection,
		SkillsSection,
		PartnersSection,
		HobbiesSection,
	},
	computed: {
		...mapState(['attributes', 'fetching_attrs', 'skills', 'partners', 'hobbies']),
		...mapGetters(['skillsDescription', 'aboutMeDescription']),
	},
	created() {
		this.$store.dispatch('LOAD_ATTRIBUTES');
		this.$store.dispatch('LOAD_SKILLS');
		this.$store.dispatch('LOAD_PARTNERS');
		this.$store.dispatch('LOAD_HOBBIES');
	},
};
</script>
