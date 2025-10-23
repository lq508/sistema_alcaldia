/*

class Mapa_radar{

  constructor(){

    this.Generar_mapa();
    this.Colocar_coordenadas();


  }

  Colocar_coordenadas(){

    /*
  8.870096, -64.144228
    */

  /*

    let btn_centrar = document.querySelector('#btn-centrar');

    btn_centrar.addEventListener('click', (evento)=>{

      let input_coord = document.querySelector('#input-coords').value;


      
      const map = Radar.ui.map({
        container: 'map',
        style: 'radar-default-v1',
          center: [8.870106, -64.144151],
        zoom: 10,
        langauge: 'en-US',
      });
    });


  }


  Generar_mapa(){

    Radar.initialize('prj_live_pk_8c57e45ca42c403b3797719963a01f2fd9a99893');

      // create map
    const map = Radar.ui.map({
      container: 'map',
    });

      // add marker on map click
    map.on('click', (e) => {
      const { lng, lat } = e.lngLat;

        // create marker from click location
      const marker = Radar.ui.marker()
      .setLngLat([lng, lat])
      .addTo(map);

        // fit map to markers
      map.fitToMarkers({ maxZoom: 14, padding: 80 });

        // add listener to remove marker on click
      marker.on('click', (e) => {
        marker.remove();
          map.fitToMarkers({ maxZoom: 14, padding: 80 }); // refit after marker removed
        });
    });

    let generar_captura  = document.querySelector('.generar_capture');
    generar_captura.addEventListener('click', (evento)=>{

      alert('click');

    }); 


  }


}


let mapa_radar = new Mapa_radar();



*/






let map;
let drawingManager;
let polygon = null;
const coordsTextarea = document.getElementById('coordenadas');
const inputCoords = document.getElementById('input-coords');
const btnCentrar = document.getElementById('btn-centrar');
const btnLimpiar = document.getElementById('btn-limpiar');
const btnDibujar = document.getElementById('btn-dibujar');





function Generar_mapa(){

  let generar_capture = document.querySelector('.generar_capture');

  generar_capture.addEventListener('click', ()=>{


    const text = inputCoords.value;
    const parts = text.split(',');
    if(parts.length !== 2) {
      alert('Por favor ingresa coordenadas en formato "latitud,longitud" separadas por coma.');
      return;
    }
    const lat = parseFloat(parts[0].trim());
    const lng = parseFloat(parts[1].trim());

    /*https://api.radar.io/maps/static?width=910&height=320&center=8.870106,%20-64.144151&zoom=20&style=radar-default-v1&scale=2&markers=color:0x000257|40.73430,-73.99110&publishableKey=prj_live_pk_8c57e45ca42c403b3797719963a01f2fd9a99893*/  
    
    // Crear enlace para descargar
    
    let content_imagen_ficha = document.querySelector('.imagen_ficha');
    let imagen = document.createElement('img');
    let url_imagen = ''

    url_imagen= 'https://api.radar.io/maps/static?width=910&height=320&center=' + lat + ',' + lng + '&zoom=20&style=radar-default-v1&scale=2&markers=color:0x000257|'+ lat + ',' + lng + '&publishableKey=prj_live_pk_8c57e45ca42c403b3797719963a01f2fd9a99893';



    let almacenado_imagen = document.querySelector(".imagen_ficha");

    almacenado_imagen.style.height='200px';

    let content_imagen_verificacion = document.querySelector(".content_imagen");


    console.log(almacenado_imagen + " aqui esta el almacenado ");
    if(!content_imagen_verificacion){

      let content_imagen = document.createElement("img");

      content_imagen.src = url_imagen;

      content_imagen.classList.add("content_imagen");

      almacenado_imagen.appendChild(content_imagen);

    } else {
      content_imagen_verificacion.src = url_imagen;

      content_imagen_verificacion.classList.add("content_imagen");
    }



    });


  

}

Generar_mapa();


function actualizarCoordenadas() {
  if (!polygon) {
    coordsTextarea.value = '';
    return;
  }
  const path = polygon.getPath();
  const coords = [];
  for (let i = 0; i < path.getLength(); i++) {
    const latLng = path.getAt(i);
    coords.push(latLng.lat().toFixed(6) + ', ' + latLng.lng().toFixed(6));
  }
  coordsTextarea.value = coords.join('\n');
}
 /*8.895416987317349, -64.22417577521534*/



function inicializarMapa() {
      const posicionInicial = {lat: 8.895416987317349, lng: -64.22417577521534}; // Santiago Chile

      map = new google.maps.Map(document.getElementById('map'), {
        center: posicionInicial,
        zoom: 13,
        streetViewControl: false,
        mapTypeControl: false,
        fullscreenControl: false,
        zoomControl: true,
      });

      // Inicializar Drawing Manager pero no activar dibujo hasta que el usuario pulse el botón
      drawingManager = new google.maps.drawing.DrawingManager({
        drawingMode: null,  // No dibujar por defecto
        drawingControl: false,
        polygonOptions: {
          strokeColor: '#6200ea',
          strokeOpacity: 0.8,
          strokeWeight: 3,
          fillColor: '#6200ea',
          fillOpacity: 0.25,
          editable: true,
          draggable: true
        },
      });

      drawingManager.setMap(map);

      // Evento cuando se complete el dibujo de polígono
      google.maps.event.addListener(drawingManager, 'polygoncomplete', function(p) {
        // Si ya hay un polígono, eliminarlo
        if (polygon) {
          polygon.setMap(null);
        }
        polygon = p;

        // Detener modo dibujo tras completar
        drawingManager.setDrawingMode(null);

        adicionarListenersPolygon(polygon);
        actualizarCoordenadas();
      });

      // Actualizar input centro al mover mapa
      map.addListener('center_changed', () => {
        const c = map.getCenter();
        if(c) {
          inputCoords.value = c.lat().toFixed(6) + ',' + c.lng().toFixed(6);
        }
      });

      // Botones
      btnCentrar.addEventListener('click', () => {
        const text = inputCoords.value;
        const parts = text.split(',');
        if(parts.length !== 2) {
          alert('Por favor ingresa coordenadas en formato "latitud,longitud" separadas por coma.');
          return;
        }
        const lat = parseFloat(parts[0].trim());
        const lng = parseFloat(parts[1].trim());
        if(isNaN(lat) || isNaN(lng)) {
          alert('Coordenadas inválidas. Asegúrate que sean números válidos.');
          return;
        }
        map.panTo({lat: lat, lng: lng});
      });

      btnLimpiar.addEventListener('click', () => {
        if(polygon) {
          polygon.setMap(null);
          polygon = null;
          coordsTextarea.value = '';
        }
      });

      btnDibujar.addEventListener('click', () => {
        // Cambiar modo dibujo - activarlo o desactivarlo
        if (drawingManager.getDrawingMode()) {
          drawingManager.setDrawingMode(null);
        } else {
          drawingManager.setDrawingMode(google.maps.drawing.OverlayType.POLYGON);
        }
      });
    }

    // Añade listeners para actualización al mover vértices o arrastrar
    function adicionarListenersPolygon(poligono) {
      const path = poligono.getPath();
      path.addListener('set_at', actualizarCoordenadas);
      path.addListener('insert_at', actualizarCoordenadas);
      path.addListener('remove_at', actualizarCoordenadas);
      google.maps.event.addListener(poligono, 'dragend', actualizarCoordenadas);
    }

    