<script setup>
import { reactive, ref, watch } from 'vue';
import { useUsersStore } from '../stores/User';

const show = ref('infos');
const store = useUsersStore()
const infos = reactive({
    username: '',
    email: '',
    birthday: ''
})
const passwords = reactive({
    old: '',
    new: '',
    confirm: '',
})

const getAge = (birthday) => {
    const birthYear = new Date(birthday).getFullYear()
    const currentYear = new Date().getFullYear()
    return currentYear - birthYear
}

const editPass = () => { 
    console.log(show.value);
    
    show.value = 'pass' 
}
const editInfo = () => { 
    console.log(show.value);
    
    show.value = 'infos' 
}

const update = () => {
    if (infos.username.trim() == '' || infos.email.trim() == '') return console.log('Les infos ne sont pas valide');
    
    const age = getAge(infos.birthday);
    if (age < 13 || age > 35) return onsole.log("L'age entrée n'est pas authorisé (13-35)");

    const data = {
        username: infos.username.trim(),
        birthday: infos.birthday
    }

    if (infos.email.trim() !== store.currentUser.email) data.email = infos.email.trim();
    
    store.changeInfos(store.currentUser.id, data)
}

const updatePass = () => {
    if(passwords.old.trim() == '' || passwords.new.trim() == '' || passwords.confirm.trim() == '') return console.log('Les infos ne sont pas valide');

    if (passwords.new !== passwords.confirm) return console.log('Vos nouveaux ,ot de passe oivent être identique');
    if (passwords.old == passwords.new) return console.log('Votre mot de passe doit être différent du dernier');

    store.updatePassword(store.currentUser.id, {
        password: passwords.old,
        newpassword: passwords.new
    })
}

watch(
  () => store.currentUser,
  (newData) => {
    const birthday = new Date(newData.birthday);

    infos.username = newData.username,
    infos.email = newData.email,
    infos.birthday = birthday.toISOString().slice(0, 10)
  },
  { immediate: true },
)

</script>

<template>
    <div>
        <div v-if="show=='infos'">
            <form @submit.prevent="update" >

                <label for="username">Username</label>
                <input type="username" id="username"  v-model="infos.username" required><br><br>

                <label for="email">Titre</label>
                <input type="email" id="email" name="email" v-model="infos.email" required><br><br>

                <label for="birthday">Birthday</label>
                <input type="date" id="birthday" name="birthday" v-model="infos.birthday"  required><br><br>

                <button
                    type="submit"
                >
                    Modifier
                </button>
            </form>
            <button @click="editPass">
                Change password
            </button>
        </div>
        <div v-else >
            <form >

                <label for="old">old Password</label>
                <input type="password" id="old"  v-model="passwords.old" required><br><br>

                <label for="new">new Password</label>
                <input type="password" id="new" v-model="passwords.new" required><br><br>

                <label for="confirm">confirm Password</label>
                <input type="password" id="confirm" v-model="passwords.confirm"  required><br><br>

                <button
                    @click="updatePass, editInfo"
                >
                Modifier
                </button>
            </form>
            <button @click="editInfo">
                Annuler
            </button>
        </div>
    </div>
    

    
</template>