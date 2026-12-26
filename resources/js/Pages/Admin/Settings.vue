<script setup>
import {Head,useForm} from '@inertiajs/vue3';
import AdminLayout from '../../Components/AdminLayout.vue';
const props=defineProps({settings:Object});
const form=useForm({business_name:props.settings.business_name,whatsapp:props.settings.whatsapp||'',tagline:props.settings.tagline,intro:props.settings.intro||'',hero_image:null,logo:null,facebook_url:props.settings.facebook_url||'',instagram_url:props.settings.instagram_url||'',youtube_url:props.settings.youtube_url||'',seo_title:props.settings.seo_title||'',seo_description:props.settings.seo_description||''});
const fields=[['business_name','Nama bisnes','text',true],['whatsapp','Nombor WhatsApp (contoh 60123456789)','tel'],['tagline','Tajuk utama','text',true],['intro','Pengenalan','textarea'],['facebook_url','Pautan Facebook','url'],['instagram_url','Pautan Instagram','url'],['youtube_url','Pautan channel YouTube','url'],['seo_title','Tajuk SEO','text'],['seo_description','Penerangan SEO','textarea']];
</script>
<template>
<Head title="Tetapan website"/>
<AdminLayout title="Tetapan"><div class="admin-heading"><div><h1>Tetapan website</h1><p>Ubah maklumat perniagaan tanpa coding.</p></div></div>
<section class="admin-card"><form class="editor-form" @submit.prevent="form.post('/admin/settings',{forceFormData:true,preserveScroll:true,onSuccess:()=>form.reset('hero_image','logo')})">
<div v-for="[key,label,type,required] in fields" :key="key"><label>{{label}}<textarea v-if="type==='textarea'" v-model="form[key]" rows="3"></textarea><input v-else v-model="form[key]" :type="type" :required="required"></label><small class="error">{{form.errors[key]}}</small></div>
<label>Logo (JPG, PNG, WebP)<input type="file" accept="image/jpeg,image/png,image/webp" @change="form.logo=$event.target.files[0]||null"></label><img v-if="settings.logo_url" :src="settings.logo_url" class="preview" alt="Logo"><small class="error">{{form.errors.logo}}</small>
<label>Gambar utama website<input type="file" accept="image/jpeg,image/png,image/webp" @change="form.hero_image=$event.target.files[0]||null"></label><img v-if="settings.hero_url" :src="settings.hero_url" class="preview" alt="Gambar utama"><small class="error">{{form.errors.hero_image}}</small>
<button type="submit" class="btn primary" :disabled="form.processing">Simpan tetapan</button>
</form></section></AdminLayout>
</template>
