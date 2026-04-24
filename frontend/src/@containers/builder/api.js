import axios from 'axios';
import { api2, Auth,SessionStorage } from "@services";
import * as R from 'ramda';

export const fetchProject = form => axios.get(`/v1/company/project/${form.project_id}`);
export const fetchTemplate = form => axios.get(`/v1/company/template/${form.template_id}`);

export const editPage = form => axios.post(`/v1/${Auth.role}/page`, form);
export const delPage = pageID => axios.get(`/v1/${Auth.role}/page/${pageID}`);