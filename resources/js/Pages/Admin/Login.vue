<script setup>
import {Head,useForm} from '@inertiajs/vue3';
import {Sprout,ArrowLeft} from 'lucide-vue-next';
const form=useForm({email:'',password:''});
</script>
<template>
<Head title="Log masuk admin"/>
<main class="login-page"><div class="login-card"><a class="text-link" href="/"><ArrowLeft :size="16"/> Laman utama</a><div class="brand-symbol"><Sprout :size="30"/></div><h1>Log masuk admin</h1><p>Urus servis, portfolio dan tetapan website.</p>
<form @submit.prevent="form.post('/admin/login',{onFinish:()=>form.reset('password')})">
<label>E-mel<input v-model="form.email" type="email" required autocomplete="username"></label><small class="error">{{form.errors.email}}</small>
<label>Kata laluan<input v-model="form.password" type="password" required autocomplete="current-password"></label><small class="error">{{form.errors.password}}</small>
<button class="btn primary full" type="submit" :disabled="form.processing">Log masuk</button>
</form></div></main>
</template>
