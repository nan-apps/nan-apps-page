<template>
	<div>
		<loading v-if="fetching_data" />

		<div v-else class="btn-group" role="group" aria-label="Filtrar proyectos">
			<template v-for="tag in allTags" :key="tag.key">
				<a
					href="#"
					:title="tag.description"
					:class="['btn', 'btn-cta-secondary', { active: tag.key === active_filter_tag }, tag.css_class]"
					@click.prevent.stop="$emit('select', tag.key)">
					{{ tag.name }} <i v-show="tag.key === active_filter_tag" class="fa fa-check"></i>
				</a>
				{{ ' ' }}
			</template>
		</div>
	</div>
</template>

<script>
import Loading from './Loading.vue';

export default {
	props: ['fetching_data', 'tags', 'active_filter_tag'],
	emits: ['select'],
	components: { Loading },
	computed: {
		allTags() {
			return [...this.tags, { key: 'all', name: 'Todos' }];
		},
	},
};
</script>
