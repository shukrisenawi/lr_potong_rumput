<script setup>
import {computed,ref,watch} from 'vue';
import {Head,Link,useForm,router} from '@inertiajs/vue3';
import {Plus,Pencil,Trash2,X,ExternalLink} from 'lucide-vue-next';
import AdminLayout from '../../Components/AdminLayout.vue';
const props=defineProps({resource:String,items:Object,services:Array});
const definitions={
 services:{title:'Perkhidmatan', fields:[['title','Nama servis','text',true],['description','Penerangan','textarea'],['starting_price','Harga bermula (RM)','number'],['sort_order','Susunan','number']]},
 portfolios:{title:'Portfolio',fields:[['title','Tajuk projek','text',true],['location','Lokasi','text'],['work_date','Tarikh kerja','date'],['service_id','Perkhidmatan','service'],['description','Penerangan','textarea'],['youtube_url','YouTube / Shorts (pilihan)','url']]},
 videos:{title:'Video YouTube',fields:[['title','Tajuk video','text',true],['youtube_url','Pautan YouTube / Shorts','url',true],['description','Penerangan','textarea'],['sort_order','Susunan','number']]},
 areas:{title:'Kawasan servis',fields:[['name','Nama kawasan','text',true],['sort_order','Susunan','number']]},
 testimonials:{title:'Testimoni',fields:[['name','Nama pelanggan','text',true],['location','Lokasi','text'],['quote','Maklum balas','textarea',true]]}
};
const def=computed(()=>definitions[props.resource]);
const form=useForm({title:'',name:'',description:'',location:'',work_date:'',service_id:'',youtube_url:'',sort_order:0,starting_price:'',quote:'',published:false,featured:false,before_image:null,after_image:null,gallery:[],image:null,remove_image:false}), editing=ref(null), show=ref(false);
function defaults(item){let data={}; for(const [key,,type] of def.value.fields){data[key]=item?.[key] ?? (type==='number'&&key==='sort_order' ? 0:'');}
 if(['portfolios','videos'].includes(props.resource)) data.youtube_url=item?.youtube_id?'https://youtu.be/'+item.youtube_id:'';
 data.published=item ? !!item.published : ['services','areas'].includes(props.resource);
  if(props.resource==='portfolios')Object.assign(data,{featured:!!item?.featured,before_image:null,after_image:null,gallery:[]});
  if(props.resource==='services')Object.assign(data,{image:null,remove_image:false});
 return data;}
function edit(item=null){ editing.value=item; form.reset(); Object.assign(form,defaults(item)); form.clearErrors(); show.value=true;}
function close(){ show.value=false; editing.value=null; form.clearErrors();}
function save(){form.transform(data=>Object.fromEntries(Object.keys(defaults(editing.value)).map(key=>[key,data[key]]))).post('/admin/'+props.resource+(editing.value?'/'+editing.value.id:''),{forceFormData:true,preserveScroll:true,onSuccess:close});}
function remove(item){if(confirm('Padam rekod ini?'))router.delete('/admin/'+props.resource+'/'+item.id,{preserveScroll:true,onSuccess:()=>{if(editing.value?.id===item.id)close();}});}
function removeImage(img){if(confirm('Padam gambar ini?'))router.delete('/admin/portfolio-images/'+img.id,{preserveScroll:true,onSuccess:()=>{const current=props.items.data.find(x=>x.id===editing.value?.id); if(current)editing.value=current;}});}
watch(()=>props.resource,close);
</script>
<template>
<Head :title="def.title+' | Admin'"/>
<AdminLayout :title="def.title">
 <div class="admin-heading"><div><h1>{{def.title}}</h1><p>{{items.total}} rekod</p><p v-if="resource==='services'">Urus kad dalam bahagian “Kerja apa yang anda perlukan?”. Susunan paling kecil dipaparkan dahulu.</p></div><button class="btn primary" @click="edit()"><Plus :size="20"/> {{resource==='services'?'Tambah Servis':'Tambah'}}</button></div>
 <div v-if="show" class="admin-card editor">
  <div class="admin-heading"><h2>{{editing?'Edit':'Tambah'}} {{def.title.toLowerCase()}}</h2><button class="icon-btn" @click="close" aria-label="Tutup"><X/></button></div>
  <form @submit.prevent="save" :key="resource+'-'+(editing?.id||'new')" class="editor-form">
    <div v-for="[key,label,type,required] in def.fields" :key="key"><label>{{label}}<textarea v-if="type==='textarea'" v-model="form[key]" rows="4" :required="required"></textarea><select v-else-if="type==='service'" v-model="form[key]"><option value="">Tiada</option><option v-for="s in services" :key="s.id" :value="s.id">{{s.title}}</option></select><input v-else v-model="form[key]" :type="type" :required="required" :min="type==='number'?0:undefined"></label><small class="error">{{form.errors[key]}}</small></div>
     <template v-if="resource==='services'">
       <div><label>Gambar kad (JPG, PNG atau WebP, maksimum 8 MB)<input type="file" accept="image/jpeg,image/png,image/webp" @change="form.image=$event.target.files[0]||null"></label><small class="error">{{form.errors.image}}</small>
       <img v-if="editing?.image_url && !form.remove_image" :src="editing.image_url" class="preview" alt="Gambar servis">
       <label v-if="editing?.image_url" class="check-line"><input type="checkbox" v-model="form.remove_image"> Buang gambar sedia ada</label>
       <p class="muted">Jika tiada gambar, gambar lalai digunakan. Gambar baharu menggantikan gambar lama.</p></div>
     </template>
     <template v-if="resource==='portfolios'">
      <div class="form-row"><div><label>Gambar sebelum<input type="file" accept="image/jpeg,image/png,image/webp" @change="form.before_image=$event.target.files[0]||null"></label><img v-if="editing?.before_url" :src="editing.before_url" class="preview" alt="Sebelum"><small class="error">{{form.errors.before_image}}</small></div><div><label>Gambar selepas<input type="file" accept="image/jpeg,image/png,image/webp" @change="form.after_image=$event.target.files[0]||null"></label><img v-if="editing?.after_url" :src="editing.after_url" class="preview" alt="Selepas"><small class="error">{{form.errors.after_image}}</small></div></div>
      <label>Galeri tambahan (maksimum 10 gambar setiap muat naik)<input type="file" multiple accept="image/jpeg,image/png,image/webp" @change="form.gallery=Array.from($event.target.files)"></label>
      <div class="error" v-for="(err,k) in form.errors" :key="k"><template v-if="k.startsWith('gallery')">{{err}}</template></div>
      <div v-if="editing?.gallery?.length" class="admin-gallery"><div v-for="g in editing.gallery" :key="g.id"><video v-if="g.is_video" :src="g.url" controls preload="metadata"></video><img v-else :src="g.url" alt="Galeri"><button type="button" class="icon-btn danger" @click="removeImage(g)" aria-label="Padam gambar"><Trash2 :size="18"/></button></div></div>
      <label class="check-line"><input type="checkbox" v-model="form.featured"> Utamakan dalam portfolio</label>
    </template>
    <label class="check-line"><input type="checkbox" v-model="form.published"> Diterbitkan kepada pelanggan</label><small class="error">{{form.errors.published}}</small>
    <div v-if="form.progress" class="muted">Muat naik: {{form.progress.percentage}}%</div><div class="form-actions"><button class="btn primary" :disabled="form.processing" type="submit">Simpan</button><button class="btn secondary" type="button" @click="close">Batal</button></div>
  </form>
 </div>
 <section class="admin-card">
  <div v-if="!items.data.length" class="empty">Belum ada rekod.</div>
  <div v-for="item in items.data" :key="item.id" class="record-line">
     <img v-if="resource==='portfolios' && (item.after_url||item.before_url)" :src="item.after_url||item.before_url" class="record-thumb" alt="">
     <img v-if="resource==='services' && item.image_url" :src="item.image_url" class="record-thumb" alt="">
    <div class="record-info"><strong>{{item.title||item.name}}</strong><small v-if="item.location">{{item.location}}</small><small v-if="item.starting_price">Dari RM{{item.starting_price}}</small></div>
     <span :class="['status',item.published?'published':'draft']">{{item.published?'Diterbitkan':'Draf'}}</span><div class="record-actions"><a v-if="resource==='portfolios'&&item.published" :href="'/portfolio/'+item.slug" target="_blank" rel="noopener" class="icon-btn" aria-label="Lihat"><ExternalLink :size="17"/></a><button class="icon-btn" @click="edit(item)" :aria-label="'Edit '+(item.title||item.name)"><Pencil :size="17"/></button><button class="icon-btn danger" @click="remove(item)" :aria-label="'Padam '+(item.title||item.name)"><Trash2 :size="17"/></button></div>
  </div>
  <div class="pagination" v-if="items.last_page>1"><Link v-if="items.prev_page_url" :href="items.prev_page_url">Sebelumnya</Link><span>{{items.current_page}} / {{items.last_page}}</span><Link v-if="items.next_page_url" :href="items.next_page_url">Seterusnya</Link></div>
 </section>
</AdminLayout>
</template>
