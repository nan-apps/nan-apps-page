<template>
	<section>
		<img class="earth" src="/img/earth.png" alt="" />
		<header class="header">
			<div class="container">

				<a href="/">
					<img class="profile-image img-responsive pull-left img-thumbnail img-circle" src="/img/profile.png" :alt="developer" />
				</a>

				<div class="profile-content pull-left">
					<h1 class="name">{{ developer }}</h1>
					<h2 class="desc">{{ title }}</h2>

					<ul class="social list-inline">
						<li v-for="link in links" :key="link.title">
							<a :title="link.title" target="_blank" rel="noopener" :href="link.href"><i :class="['fa', link.icon]"></i></a>
						</li>
					</ul>
				</div>

				<router-link to="/contact" class="btn btn-cta-primary pull-right">
					<i class="fa fa-paper-plane"></i> Contactame
				</router-link>

			</div>
		</header>
	</section>
</template>

<script>
export default {
	props: ['developer', 'title'],
	created() {
		this.links = [
			{ title: 'Github', icon: 'fa-github-alt', href: 'https://github.com/nan-apps/' },
			{ title: 'Linkedin', icon: 'fa-linkedin', href: 'https://www.linkedin.com/in/nangastonr' },
		];
	},
};
</script>
