<script setup>
import { ref } from 'vue';
import { AuthStore } from '../stores/AuthStore';


const auth = AuthStore();
const name = ref('');
const email = ref('');
const password = ref('');
const password_confirmation = ref('');

const Registerbutt = async () => {

    const data = {
        name: name.value,
        email: email.value,
        password: password.value,
        password_confirmation: password_confirmation.value,
    }
    try {
        console.log('test1')
        await auth.register(data)
    } catch (err) {
        console.error("Error registration", err);
    }
};
</script>

<template>
    <form @submit.prevent="Registerbutt">
        <div>
            <label for="name">Nom :</label>
            <input type="text" id="name" v-model="name" required />
        </div>
        <div>
            <label for="email">Email :</label>
            <input type="email" id="email" v-model="email" required />
        </div>
        <div>
            <label for="password">Mot de passe :</label>
            <input type="password" id="password" v-model="password" required />
        </div>

        <div>
            <label for="password_confirmation">Confimation:</label>
            <input v-model="password_confirmation" type="password" required/>
        </div>
        <button type="submit">Register</button>
    </form>
</template>