import { api2, Auth } from "@services";

export const fetchProjects = () => api2.get(`/v1/company/projects`);
export const fetchDomains = () => api2.get(`/v1/company/domains`);
export const fetchTemplates = () => api2.get(`/v1/company/templates`);

export const fetchConnects = () => api2.get(`/v1/company/connects`);

export const removeProject = (id) => api2.get(`/v1/company/project/del/${id}`);

export const removeTemplate = (id) => api2.get(`/v1/${Auth.role}/template/del/${id}`);
export const editTemplatePreview = (data) => api2.post(`/v1/${Auth.role}/template`, data);