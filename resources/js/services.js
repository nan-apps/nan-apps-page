const API = '/api/v1';

async function request(path, options = {}) {
    const response = await fetch(`${API}/${path}`, {
        ...options,
        headers: { Accept: 'application/json', 'Content-Type': 'application/json' },
    });

    if (!response.ok) {
        throw new Error(`Error ${response.status} en ${path}`);
    }

    return response.json();
}

export const getProjects = () => request('projects');
export const getTags = () => request('tags');
export const getHobbies = () => request('hobbies');
export const getSkills = () => request('skills');
export const getPartners = () => request('partners');

// [{ key, value }] => { key: value }
export const getAttributes = async () =>
    Object.fromEntries((await request('attributes')).map(({ key, value }) => [key, value]));

export const sendContactMessage = (data) =>
    request('contact_messages', { method: 'POST', body: JSON.stringify(data) });
