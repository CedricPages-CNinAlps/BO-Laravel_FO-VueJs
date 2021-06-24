export const appels = function() {
    let jumbotronsList = {};
    let agencesList = {};
    let activitiesList = {};
    let teamsList = {};
    let employeesList = {};
    let chantiersList = {};

    axios.all([
        axios.get('http://127.0.0.1:8000/jumbotronsList'),
        axios.get('http://127.0.0.1:8000/agencesList'),
        axios.get('http://127.0.0.1:8000/activitiesList'),
        axios.get('http://127.0.0.1:8000/teamsList'),
        axios.get('http://127.0.0.1:8000/employeesList'),
        axios.get('http://127.0.0.1:8000/chantiersList'),
    ])
        .then(
            axios.spread((
                jumbotronsListResponse,
                agencesListResponse,
                activitiesListResponse,
                teamsListResponse,
                employeesListResponse,
                chantiersListResponse
            ) => {
                jumbotronsList = jumbotronsListResponse.data;
                agencesList = agencesListResponse.data;
                activitiesList = activitiesListResponse.data;
                teamsList = teamsListResponse.data;
                employeesList = employeesListResponse.data;
                chantiersList = chantiersListResponse.data;
            })
        )

    return jumbotronsList,
     agencesList,
     activitiesList,
     teamsList,
     employeesList,
     chantiersList;

}
