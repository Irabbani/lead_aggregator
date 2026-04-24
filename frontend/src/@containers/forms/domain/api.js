import { api2 } from "@services";

export const fetchDomain = () => api2.get(`/v1/company/domains`);

export const customizeDomain = form => api2.post(`/v1/company/domain`, form);

export const customizeProject = form => api2.post(`/v1/company/project`, form);

export const connectProjectToDomain = form => api2.post(`/v1/company/connect`, form);

export const customizeTemplate = form => api2.post(`/v1/admin/template`, form);