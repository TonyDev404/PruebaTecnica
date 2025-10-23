import { useEffect, useState } from 'react'
import "./App.css"

function App() {

  //Manejamos el cambio de estado (tanto para el filtro, como la Data que se va a mostrar) con useState (importarlo de igual forma)
  const [filtro, setFiltro] = useState(""); //Parametro (texto) de busqueda
  const [data, setData] = useState([]); //Datos cargados del JSON

  //Cargamos los datos del JSON con useEffect (importarlo)
  useEffect(() => {
    fetch("/data.json") //Cargamos el archivo JSON desde Public
      .then(r => r.json()) //Esperamos la informacion y la cargamos en JSON
      .then(data => setData(data)) //Aqui actualizamos y pasamos la informacion a data
      .catch(er => console.log(`Ocurrio un error al cargar los datos: ${er}`)) //Manejamos error si se produce un problema al trataas de cargar la DATA
  }, []);



  //Esta funcion sirve para manejar el cambio del input
  const handleSearch = (event) => {
    //Almacena el nuevo valor de "filtro"
    setFiltro(event.target.value.toLowerCase().trim());
    //Lo convertimos a minusculas para evitar caseSensitive
  }

  //Filtra los items basado en la busqueda, normalizando el nombre en minusculas y comparandolo exactamente con el estado actualizado de filtro
  const filterData = filtro != "" ? data.filter((user) => user.estado.toLowerCase() === filtro) : data
  //Preguntamos si filtro tiene algun valor y en caso de ser "activo/inactivo" muestra los datos relacionados, en caso contrario mandamos a mostrar la data de forma normal

  return (
    <>
      {/* Pasamos el valor del filtro y llamamos a la funcion para manejar el nuevo valor*/}
      <input
        type="text"
        placeholder="Buscar activo/inactivo"
        value={filtro}
        //Establece el valor del parametro filtro del useState cada que el usuario escribe en el input
        onChange={handleSearch}
        //Le damos estilo al input con el contenido, un padding de 2 y margin-buttom de 6 con bordes redondeados
        //Tambien ponemos un poco de estilo al hacer click y seleciconar el input para que sea mas visual
        className="w-max p-2 mb-6 border rounded-md focus:bg-indigo-200 focus:outline focus:outline-sky-500"
      />

      <div>
        {/* Activamos el grid y definimos como se van a comportar las columnas con diferentes tamanios de pantalla*/}
        <ul className="grid sm:grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
          {
            filterData.map((user) => (
              //Damos color y borde redondeado a los elementos de la lista y sombra, ademas agregamos un efecto de transicion cuando pasamos el curso sobre el elemento para que se destaque
              <li key={user.id} className="bg-indigo-100 border border-gray-200 rounded-lg p-4 shadow-sm hover:shadow-lg hover:bg-indigo-200 transition">
                {/* Hacemos que el usuario destaque del resto del cuerpo */}
                <h4 className="text-lg font-bold text-blue-400">Usuario: {user.username}</h4>
                {/* Damos un poco de formato al cuerpo del elemento para que sea legible a la mayoria de personas */}
                <p className="text-md font-semibold">Correo: {user.email}</p>
                <p className="text-md font-semibold">Estado: {user.estado}</p>
              </li>
            ))
          }
        </ul>
      </div>
    </>
  )
}

export default App
