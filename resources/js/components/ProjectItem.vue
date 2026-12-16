<template>
	<div class="item row">

		<div class="col-md-4 col-sm-4 col-xs-12 text-center">
			<img
				v-if="project.img_ext"
				class="img-responsive project-image"
				:src="`/img/projects/${project.key}_thumb.${project.img_ext}`"
				:alt="project.name" />

			<i v-else class="fa fa-code fa-5x fa-border"></i>
		</div>

		<div class="desc col-md-8 col-sm-8 col-xs-12">
			<h3 class="title">
				{{ project.name }}
				<span>
					<template v-for="tag in project.tags" :key="tag.key">
						<span :title="tag.description" class="label label-theme">{{ tag.name }} </span>
					</template>
				</span>
			</h3>

			<div v-html="project.long_desc"></div>

			<div v-if="project.partner">
				Trabajo realizado en equipo junto a
				<a :title="project.partner.description" :href="project.partner.link">{{ project.partner.name }}</a>.
			</div>

			<p v-if="project.link">
				<a class="more-link" :href="project.link" target="_blank" rel="noopener">
					<i class="fa fa-external-link"></i> Visitar el sitio
				</a>
			</p>
			<p v-if="project.github_link">
				<a class="more-link" :href="project.github_link" target="_blank" rel="noopener">
					<i class="fa fa-github-alt"></i> Ver en GitHub
				</a>
			</p>
		</div>

	</div>
</template>

<script>
export default {
	props: ['project'],
};
</script>
