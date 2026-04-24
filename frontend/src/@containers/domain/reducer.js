import {
  ADD_CONNECT, ADD_DATAS, ADD_DOMAIN,
  EDIT_PROJECT, DEL_PROJECT, EDIT_PROJECT_PREVIEW, EDIT_CONNECT,
  DEL_TEMPLATE, EDIT_TEMPLATE_PREVIEW
} from './actions';

const initState = {
  projects: [],
  domains: [],
  templates: [],
  connects: [],
};

const domainForm = (state = initState, action) => {
  let key;
  switch (action.type) {
    case ADD_DATAS: {
      return {
        ...state,
        projects: [...action.projects],
        domains: [...action.domains],
        templates: [...action.templates],
        connects: [...action.connects],
      };
    }
    case ADD_DOMAIN: {
      return {
        ...state,
        domains: [...state.domains, { ...action.domain }],
      };
    }
    case ADD_CONNECT: {
      return {
        ...state,
        connects: [...state.connects, { ...action.connect }],
      };
    }
    case EDIT_CONNECT: {
      console.log(action.connect,state.connects);
      state.connects.map((connect, index) => {
        if (connect.project_id == action.connect.id) {
          key = index;
        }
      });
      state.connects[key].domain_id = action.connect.domain;
      return {
        ...state,
        connects: [...state.connects],
      };
    }
    case EDIT_PROJECT: {
      state.projects.map((project, index) => {
        if (project.id == action.project.id) {
          key = index;
        }
      });
      state.projects[key].name = action.project.changeable;
      state.projects[key].company_id = action.project.company;

      return {
        ...state,
        projects: [...state.projects],
      };
    }
    case DEL_PROJECT: {
      state.projects = state.projects.filter((project) => {
        return project.id != action.pid
      })
      state.connects = state.connects.filter((connect) => {
        return connect.project_id != action.pid
      })

      return {
        ...state,
        projects: [...state.projects],
        connects: [...state.connects],
      };
    }
    case EDIT_PROJECT_PREVIEW: {
      console.log(action)
      state.projects.map((project, index) => {
        if (project.id == action.project.project_id) {
          key = index;
        }
      });
      state.projects[key] = { ...state.projects[key], preview_image: action.project.preview_image };

      return {
        ...state,
        projects: [...state.projects],
      };
    }

    case EDIT_TEMPLATE_PREVIEW: {
      state.templates.map((template, index) => {
        if (template.id == action.template.selCard) {
          key = index;
        }
      });
      state.templates[key].preview_image = action.template.src;

      return {
        ...state,
        templates: [...state.templates],
      };
    }
    case DEL_TEMPLATE: {
      state.templates = state.templates.filter((template) => {
        return template.id != action.tid
      })

      return {
        ...state,
        template: [...state.template],
      };
    }
    default: {
      return state;
    }
  }
};

export default domainForm;
