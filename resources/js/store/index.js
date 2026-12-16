import { createStore } from 'vuex';
import * as mutations from './mutations';
import * as actions from './actions';
import * as getters from './getters';

export default createStore({
    strict: import.meta.env.DEV,
    state: () => ({
        attributes: {},
        fetching_attrs: false,
        projects: {
            items: [],
            active_filter_tag: 'highlighted',
            fetching_data: false,
            tags: { items: [], fetching_data: false },
        },
        hobbies: { items: [], fetching_data: false },
        skills: { items: [], fetching_data: false },
        partners: { items: [], fetching_data: false },
    }),
    getters,
    mutations,
    actions,
});
