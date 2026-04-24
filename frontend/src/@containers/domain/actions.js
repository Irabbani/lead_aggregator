export const ADD_DATAS = 'ADD_DATAS';
export const ADD_DOMAIN = 'ADD_DOMAIN';
export const ADD_CONNECT = 'ADD_CONNECT';
export const EDIT_CONNECT = 'EDIT_CONNECT';

export const EDIT_PROJECT = 'EDIT_PROJECT';
export const EDIT_PROJECT_PREVIEW = 'EDIT_PROJECT_PREVIEW';
export const DEL_PROJECT = 'DEL_PROJECT';

export const DEL_TEMPLATE = 'DEL_TEMPLATE';
export const EDIT_TEMPLATE_PREVIEW = 'EDIT_TEMPLATE_PREVIEW';


export const addDatas = (domains, templates, projects, connects) => (
    {
        type: ADD_DATAS,
        projects: projects,
        domains: domains,
        templates: templates,
        connects: connects
    });

export const addDomain = (domain) => (
    {
        type: ADD_DOMAIN,
        domain: domain,
    });

export const editProject = (project) => (
    {
        type: EDIT_PROJECT,
        project: project,
    });

export const editProjectPreview = (project) => ({
    type: EDIT_PROJECT_PREVIEW,
    project: project,
});

export const deleteProject = (pid) => ({
    type: DEL_PROJECT,
    pid: pid,
});
export const deleteTemplate = (tid) => ({
    type: DEL_TEMPLATE,
    tid: tid,
});
export const editTemplatePreview = (template) => ({
    type: EDIT_TEMPLATE_PREVIEW,
    template: template,
});

export const addConnect = (connect) => ({
    type: ADD_CONNECT,
    connect: connect,
});
export const editConnect = (connect) => ({
    type: EDIT_CONNECT,
    connect: connect,
});
