import { defineStore } from "pinia";
import { AuthModel } from "../services/auth";

export const AuthStore = defineStore('auth', {

    state: () => ({
        user: null,
        token: localStorage.getItem("token") || null,
    }),

    getters: {

    },

    actions: {
        initAuth() {
            const token = localStorage.getItem('token')

            if (token) {
                this.token = token

            }
        },

        async register(param) {
            try {

                const response = await AuthModel.register(param);
                this.user = response.data.user;
                // console.log(this.user)

            } catch (error) {
                if (error.response) {
                    if (error.response.status === 422 && error.response.data.errors) {
                        throw {
                            message: error.response.data.message || 'Validation Error'
                        };
                    }
                }
            }
        },

        /**
         * 
         * @param {Object} param
         */
        async login(param) {
            try {
                const response = await AuthModel.login(param);

                this.user = response.data.user;
                console.log(this.user);
                localStorage.setItem("token", this.token);

            } catch (error) {
                if (error.response) {
                    if (error.response.status === 422 && error.response.data.errors) {
                        throw {
                            message: error.response.data.message || 'Validation Error'
                        };
                    }
                }
            }
        },
    }
})

