import { yearsSince } from '../dates';

export const filteredProjects = ({ projects }) => {
    const active = projects.active_filter_tag;

    const items =
        !active || active === 'all'
            ? projects.items
            : projects.items.filter((project) => project.tags.some((tag) => tag.key === active));

    return [...items].sort((a, b) => (b.created_at ?? '').localeCompare(a.created_at ?? ''));
};

export const orderedTags = ({ projects }) =>
    [...projects.tags.items].sort((a, b) => (b.order ?? 0) - (a.order ?? 0));

export const aboutMeDescription = ({ attributes }) =>
    (attributes.about_me ?? '').replace('%age%', yearsSince(attributes.birthdate));

export const skillsDescription = ({ attributes }) =>
    (attributes.skills ?? '').replace('%programming_startdate%', yearsSince(attributes.programming_startdate));
