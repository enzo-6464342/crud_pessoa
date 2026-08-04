<template>\
<div class="container mt-4">
    <h1>cadastro pessoal</h1>


    <div>
        <input v-model="nome" type="form-control">
 <input type="text" placeholder="Digite seu nome" class="form-control"/>
 <button @click="salva" class="btn btn_primary">Cadastrar</button>
    </div>

    <div>
        <H2>Lista de pessoas</H2>

        <ul class="list-group">
            <li v-for="pessoa in pessoas" :key="pessoa.id" class="list-group-item d-flex justify-content-between aling-items-center">
                
            </li>
        </ul>
    </div>

</div>
</template>