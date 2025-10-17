import { createRouter, createWebHistory } from 'vue-router'
import RegisterV from '../views/RegisterV.vue'

const router = createRouter({
    history: createWebHistory(import.meta.env.BASE_URL),
    routes: [
        {
            path: '/register',
            name: 'register',
            component: RegisterV,
        },
    
    
    ]
})

export default router;