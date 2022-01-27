import axios from 'axios'

export default {
    state: {
        employeesList: [],
    },
    mutations: {
        SET_EMPLOYEES_LIST(state, employeesList) {
            this.state.employeesList = employeesList
        },
    },
    actions: {
        loadEmployeesList({ commit }) {
            axios.get(process.env.MIX_APP_URL + '/employeesList').then(employeesListResponse => {
                let employeesList = employeesListResponse.data
                commit('SET_EMPLOYEES_LIST', employeesList)
            })
        },
    }
}
