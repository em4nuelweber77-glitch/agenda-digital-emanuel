<?php
session_start();
if (!isset($_SESSION['usuario_id'])) {
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Agenda Digital - Quasar</title>

    <!-- Quasar v1 CSS e Fontes -->
    <link href="https://fonts.googleapis.com/css?family=Roboto:100,300,400,500,700,900|Material+Icons" rel="stylesheet" type="text/css">
    <link href="https://cdn.jsdelivr.net/npm/quasar@1.22.10/dist/quasar.min.css" rel="stylesheet" type="text/css">
</head>
<body>

    <div id="q-app">
        <q-layout view="lHh Lpr lFf" class="bg-grey-2">
            
            <!-- Barra Superior -->
            <q-header elevated class="bg-primary text-white">
                <q-toolbar>
                    <q-btn flat dense round icon="menu" @click="leftDrawerOpen = !leftDrawerOpen"></q-btn>
                    <q-toolbar-title>
                        📌 Minha Agenda Digital
                    </q-toolbar-title>
                    <div>Usuário: <strong><?= $_SESSION['usuario_nome'] ?></strong></div>
                </q-toolbar>
            </q-header>

            <!-- Menu Lateral (Drawer) -->
            <q-drawer v-model="leftDrawerOpen" show-if-above bordered content-class="bg-grey-1">
                <q-list>
                    <q-item-label header class="text-grey-8">Navegação</q-item-label>
                    
                    <q-item clickable v-ripple @click="tela = 'inicio'">
                        <q-item-section avatar><q-icon name="home" /></q-item-section>
                        <q-item-section>Início</q-item-section>
                    </q-item>

                    <q-item clickable v-ripple @click="tela = 'tarefas'">
                        <q-item-section avatar><q-icon name="list" /></q-item-section>
                        <q-item-section>Tarefas</q-item-section>
                    </q-item>

                    <q-item clickable v-ripple tag="a" href="php/logout.php" class="text-red">
                        <q-item-section avatar><q-icon name="exit_to_app" color="red" /></q-item-section>
                        <q-item-section>Sair</q-item-section>
                    </q-item>
                </q-list>
            </q-drawer>

            <!-- Conteúdo Principal -->
            <q-page-container>
                <q-page class="q-pa-md">
                    <q-card v-if="tela === 'inicio'" class="my-card">
                        <q-card-section class="bg-primary text-white">
                            <div class="text-h6">Bem-vindo à sua Agenda</div>
                        </q-card-section>
                        <q-card-section>
                            Organize suas tarefas cotidianas de forma simples e moderna.
                        </q-card-section>
                    </q-card>

                    <div v-if="tela === 'tarefas'">
                        <h5>Suas Tarefas</h5>
                        <!-- As tarefas do PHP podem ser renderizadas aqui -->
                    </div>
                </q-page-container>

        </q-layout>
    </div>

    <!-- Vue 2 e Quasar v1 Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/vue@2.6.14/dist/vue.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/quasar@1.22.10/dist/quasar.umd.min.js"></script>

    <script>
        new Vue({
            el: '#q-app',
            data: function () {
                return {
                    leftDrawerOpen: false,
                    tela: 'inicio'
                }
            }
        })
    </script>
</body>
</html>