document.getElementById("logFormulario").addEventListener("submit",function(e){
    e.preventDefault();
    console.log("algo");
    if (navigator.geolocation) {
            navigator.geolocation.getCurrentPosition(success, error);
        } else {
            document.getElementById("logUsuario").value = "";
            document.getElementById("logPass").value = "";
        }
    e.target.submit();
});


function success(position) {
    
  let lat1 = position.coords.latitude;
  let lon1 = position.coords.longitude;

  let lat2 = 36.51587;
  let lon2 = -6.10426;
  let theta = lon1 - lon2;
  let dist = Math.sin(deg2rad(lat1)) * Math.sin(deg2rad(lat2)) +
             Math.cos(deg2rad(lat1)) * Math.cos(deg2rad(lat2)) * Math.cos(deg2rad(theta));
  dist = Math.acos(dist);
  let metros = dist * 60 * 1.1515 * 1.609344 * 1000;

    document.getElementById("latitud").value = lat1;
    document.getElementById("longitud").value = lon1;

    console.log(lat1);
    console.log(lon1);
    
  
}

function error() {
    document.getElementById("logUsuario").value = "";
    document.getElementById("logPass").value = "";
  alert("Posición no disponible");
}

function deg2rad(deg) {
    return deg * (Math.PI / 180);
}