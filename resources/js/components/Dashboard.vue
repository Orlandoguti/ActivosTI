<template v-if="listado==0">
<main class="main">
    <!-- Breadcrumb -->
    <ol class="breadcrumb">
        
    </ol>
    <div class="container-fluid">
    <template v-if="listado==1">
          <div class="card">
                <div class="card-header">
                            <div class="col-md-4">
                                <small>DASHBOARD</small>
                            </div>
                </div>
                 </div>
                 
        <div class="col-md-12" style="display: flex;">
          <div class="col-md-6">
            <div class="border">
        <div class="control-section">
            <div align="center">
      <ejs-chart
        style="display:block"
        :theme="theme"
        :primaryXAxis='primaryXAxisbard' :primaryYAxis='primaryYAxisbard'
        ref="chart"
        align="center"
        id="chartcontainerR"
        :title="titlebarrade"
        :chartArea="chartArea"
        :width="width"
        :tooltip="tooltip"
        :legendSettings="legendSettings"
        :pointRender="pointRender"       
        :loaded="loaded"
      >
        <e-series-collection>
          <e-series
            :dataSource="mas_mantenimientos"
            type="Column"
            xName="MANTENIMIENTO"
            yName="COUNT(ID)"
            name="Mantenimientos"
            width="2"
            :marker="marker"
            :cornerRadius="cornerRadius"
          ></e-series>
        </e-series-collection>
      </ejs-chart>
    </div>
        <div>
</div>
     </div>
       </div>
          </div>
          <div class="col-md-6">
            <div class="border">
         <div class="control-section">
            <div align="center">
      <ejs-chart
        style="display:block"
        :theme="theme"
        :primaryXAxis='primaryXAxisbard' :primaryYAxis='primaryYAxisbard'
        ref="chart"
        align="center"
        id="chartcontainerRdespacho"
        :title="titlebarradep"
        :chartArea="chartArea"
        :width="width"
        :tooltip="tooltip"
        :legendSettings="legendSettings"
        :pointRender="pointRender"       
        :loaded="loaded"
      >
        <e-series-collection>
           <e-series
            :dataSource="mas_prestamos"
            type="Column"
            xName="PRESTAMOS"
            yName="COUNT(ID)"
            name="Prestamos"
            width="2"
            :marker="marker"
            :cornerRadius="cornerRadius"
            fill="black"
          ></e-series>
        </e-series-collection>
      </ejs-chart>
    </div>
     </div>
     </div>
          </div>
        </div>
        
   
     </template>  

    </div>
</main>
</template>
<style scoped>
</style>
<script>
import Vue from "vue";
import { Browser } from '@syncfusion/ej2-base';


import {BarSeries,Category,ChartPlugin, LineSeries, Legend, Tooltip, DateTime,
  ColumnSeries,DataLabel,AccumulationChartPlugin, AccumulationLegend, PieSeries, AccumulationDataLabel, AccumulationTooltip } from "@syncfusion/ej2-vue-charts";
Vue.use(AccumulationChartPlugin);

Vue.use(ChartPlugin);
let selectedTheme = location.hash.split("/")[1];
selectedTheme = selectedTheme ? selectedTheme : "Material";
let theme = (selectedTheme.charAt(0).toUpperCase() + selectedTheme.slice(1)).replace(/-dark/i, "Dark");

    export default {
        data (){
            return {
                listado:1,
                theme: theme,
                detalle_ingresos:[],
                articulos:[],
                productos_area:[],
                detalle_pedidos:[],
                detalle_ventas:[],
                pedidos_area:[],
                replace:'',
        
            mas_prestamos: [],
            mas_mantenimientos: [],

            primaryXAxis: {
            valueType: 'DateTime',
            
            edgeLabelPlacement: 'Shift',
            majorGridLines: { width: 0 },
         
            },

        primaryXAxisbardi: {
            valueType: 'Category', interval: 1, majorGridLines: { width: 0 }
        },
        chartArea: { border: { width: 0 } },


      //Initializing Primary Y Axis
         primaryYAxisbardi:
        {
            majorGridLines: { width: 0 },
            majorTickLines: { width: 0 }, lineStyle: { width: 0 }, labelStyle: { color: 'transparent' }
        },

      //Initializing Primary Y Axis
       primaryYAxis: {
            labelFormat: '{value}',
            rangePadding: 'None',
            lineStyle: { width: 0 },
            majorTickLines: { width: 0 },
        
        },


      primaryXAxisli: {
         valueType : "DateTime" ,
         labelFormat : "d/MM/y" ,
         intervalType : "Days" ,
         edgeLabelPlacement : "Shift" ,
         majorGridLines : { width : 0 }},

      primaryYAxisli: {
        labelFormat: "{value}",
        lineStyle: { width: 0 },
      },

            
                
     primaryXAxisbar: {
         valueType : "DateTime" ,
         labelFormat : "d/MM/y" ,
         intervalType : "Days" ,
         edgeLabelPlacement : "Shift" ,
         majorGridLines : { width : 0 }},

      primaryYAxisbar: {
        labelFormat: "{value}",
        lineStyle: { width: 0 },
      },


      primaryXAxisbardes: {
         valueType : "DateTime" ,
         edgeLabelPlacement : "Shift" ,
         majorGridLines : { width : 0 }},
      primaryYAxisbardes: {
        labelFormat: "{value}",
        lineStyle: { width: 0 },
      },


        primaryXAxisbard: {
         valueType : "Category" ,
         edgeLabelPlacement : "Shift" ,
         majorGridLines : { width : 0 }},
       // Inicializando el eje Y primario 
      //Initializing Primary Y Axis
      primaryYAxisbard: {
        labelFormat: "{value}",
        lineStyle: { width: 0 },
        majorTickLines: { width: 0 },
        minorTickLines: { width: 0 }
      },

        primaryXAxisbarp: {
         valueType : "Category" ,
         intervalType : "Days" ,
         edgeLabelPlacement : "Shift" ,
         majorGridLines : { width : 0 }},
       // Inicializando el eje Y primario 
      //Initializing Primary Y Axis
      primaryYAxisbarp: {
        labelFormat: "{value}",
        lineStyle: { width: 0 },
        majorTickLines: { width: 0 },
        minorTickLines: { width: 0 }
      },

      //Initializing Primary Y Axis
      primaryYAxispe: {
        labelFormat: "{value}",
        lineStyle: { width: 0 },
      },
       primaryXAxispe: {
         valueType : "Category" ,
         intervalType : "Days" ,
         edgeLabelPlacement : "Shift" ,
         majorGridLines : { width : 0 }},
       // Inicializando el eje Y primario 
      //Initializing Primary Y Axis
     
        primaryXAxispro: {
            valueType: 'Category',
            majorGridLines: { width: 0 },
        },


      //Initializing Primary Y Axis
        primaryYAxispro:
        {
            lineStyle: { width: 0 },
            labelFormat: '{value}'
        },
  
       markerpro: { visible: true, width: 10, height: 10, border: { width: 2, color: '#F8AB1D' } },
       width: Browser.isDevice ? '100%' : '60%',
       tooltip: { enable: true },
        legendSettings: {
            visible: false
        },
        chartArea: {
        border: {
          width: 0
        }
      },
      width : Browser.isDevice ? '100%' : '60%',
        markerdi: { dataLabel: { visible: true, name: 'text', position: 'Top', font: { fontWeight: '600', color: '#ffffff' } } },

       markerdi1: { dataLabel: { visible: true, position: 'Top', font: { fontWeight: '600', color: '#ffffff' } } },
      marker: {
        visible: true,
        height: 10,
        width: 10
      },
      marker0: { dataLabel: { visible: true, name: 'text', position: 'Top', font: { fontWeight: '600', color: '#ffffff' } } },

       marker1: { dataLabel: { visible: true, position: 'Top', font: { fontWeight: '600', color: '#ffffff' } } },
      markerb: {
        visible: true,
        height: 10,
        width: 10
      },
      tooltip: {
        enable: true
      },

     legendSettings: { visible: true },
     dataLabel: { visible: true, position: 'Outside', name: 'nombre'},
   
     enableAnimation: true,
     enableSmartLabels: true,
	
      
      titlelineai: "Grafico de Lineas Ingresos  por dia",
       titlelineav: "Grafico de Lineas Despachos por dia",
       titlebarrai: "Grafico de Barras Ingresos por dia",
        titlebarrav: "Grafico de Barras Despachos por dia",
        titlebarrapedidos: "Grafico de Barras Productos Pedidos por dia",
        titledi: "Grafico de Barras Ingresos y Despachos",
        titlelineap: "Grafico de Lineas Productos Pedidos por dia",
         titlebarrade: "Grafico de Mantenimientos Registrados",
         titlebarrapro: "Cantidad de Productos",
         titlebarraproa: "Cantidad de Productos por Area",
        titlebarradep: "Grafico de Prestamos Registrados",
        titlebarrapedi: "Pedidos por Area"
    };
  },
  
  provide: {
    chart: [ColumnSeries,BarSeries, Category,ColumnSeries, DataLabel, LineSeries, Legend, Tooltip, DateTime],
    accumulationchart: [AccumulationLegend, PieSeries, AccumulationDataLabel, AccumulationTooltip]
  },

    methods : {

          print: function(args) {
        this.$refs.chart.print();
    },
        getMasMantenimientos() {
            let me=this;
            var url = '/dashboard';
            axios.get(url).then(function (response) {
                var respuesta= response.data;
                me.mas_mantenimientos = respuesta.mas_mantenimientos;
                console.log(me.mas_mantenimientos);
            })
            .catch(function (error) {
                console.log(error);
            });
        },  
        getMasPrestamos() {
            let me=this;
            var url = '/dashboard';
            axios.get(url).then(function (response) {
                var respuesta= response.data;
                me.mas_prestamos = respuesta.mas_prestamos;
                console.log(me.mas_prestamos);
            })
            .catch(function (error) {
                console.log(error);
            });

        },  
        },
        mounted() {
            this.getMasMantenimientos();
            this.getMasPrestamos();
        }
    }
</script>
<style scoped>    
.border{
    border: double;
}

</style>
