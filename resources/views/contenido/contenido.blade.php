@extends('principal')
    @section('contenido')

    @if(Auth::check())
            @if (Auth::user()->idrol == 1)
            
            <template v-if="menu==0">
            <home></home>
            </template>
            <template v-if="menu==1">
                <categoria></categoria>
            </template>
            <template v-if="menu==2">
                <dispositivo></dispositivo>
            </template>
            <template v-if="menu==3">
                <ingreso ></ingreso>
            </template>
            <template v-if="menu==7">
                <user></user>
            </template>
            <template v-if="menu==13">
                <dashboard></dashboard>
            </template>
            <template v-if="menu==14">
            <mantenimiento></mantenimiento>
            </template>
            <template v-if="menu==16">
            <herramienta></herramienta>
            </template>
            <template v-if="menu==17">
            <accesorios></accesorios>
            </template>
            <template v-if="menu==18">
            <contactos></contactos>
            </template>

            <template v-if="menu==19">
            <import-excel></import-excel>
            </template>
            <template v-if="menu==20">
            <asignacion></asignacion>
            </template>
            <template v-if="menu==21">
            <boleta-activos></boleta-activos>
            </template>
            <template v-if="menu==22">
            <importacion-activos></importacion-activos>
            </template>
            <template v-if="menu==23">
            <backups></backups>
            </template>

            @elseif (Auth::user()->idrol == 2)

            
            <template v-if="menu==0">
            <home></home>
            </template>
            
            <template v-if="menu==6">
                <cliente></cliente>
            </template>
            
            <template v-if="menu==2">
                <dispositivo></dispositivo>
            </template>
            <template v-if="menu==13">
                <dashboard></dashboard>
            </template>
            
             <template v-if="menu==18">
            <contactos></contactos>
            </template>

            @elseif (Auth::user()->idrol == 3)
            <template v-if="menu==0">
            <home></home>
            </template>
            
            <template v-if="menu==13">
                <dashboard></dashboard>
            </template>
            
            <template v-if="menu==6">
                <cliente></cliente>
            </template>
            @else

            @endif

    @endif
       
        
    @endsection