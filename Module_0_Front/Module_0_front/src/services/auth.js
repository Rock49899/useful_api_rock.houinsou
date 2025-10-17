import { api } from "./api";

export const AuthModel = {

    /**
     * 
     * @param {Object} data 
     * @returns utilisatur créé 
     */
    register(data){

        const response = api.post('/register', data);
        console.log(data)
        console.loh(response)
        return response;
    },

    /**
     * 
     * @param {Object} data informations de l'utilisateur
     * @returns utilisateur connecté avec son token
     */
    login(data){
        const response = api.post('/login', data);
         
        return response;
    },


    logout(){
        const response = api.post('/logout');
        return response;
    },}