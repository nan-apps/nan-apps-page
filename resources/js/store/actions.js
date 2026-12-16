import * as services from '../services';

const load = (fetchItems, setMutation, fetchingMutation) => async ({ commit }) => {
    commit(fetchingMutation, true);

    try {
        commit(setMutation, { items: await fetchItems() });
    } catch (error) {
        console.error(error);
    } finally {
        commit(fetchingMutation, false);
    }
};

export const LOAD_ATTRIBUTES = load(services.getAttributes, 'SET_ATTRIBUTES', 'FETCHING_ATTRS');
export const LOAD_PROJECTS = load(services.getProjects, 'SET_PROJECTS', 'FETCHING_PROJECTS');
export const LOAD_PROJECTS_TAGS = load(services.getTags, 'SET_PROJECTS_TAGS', 'FETCHING_PROJECTS_TAGS');
export const LOAD_HOBBIES = load(services.getHobbies, 'SET_HOBBIES', 'FETCHING_HOBBIES');
export const LOAD_SKILLS = load(services.getSkills, 'SET_SKILLS', 'FETCHING_SKILLS');
export const LOAD_PARTNERS = load(services.getPartners, 'SET_PARTNERS', 'FETCHING_PARTNERS');

export const CHANGE_ACTIVE_FILTER_TAG = ({ commit }, { tag_key }) => {
    commit('SET_ACTIVE_FILTER_TAG', { tag_key });
};
