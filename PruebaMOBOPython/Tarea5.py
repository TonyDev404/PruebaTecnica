#Creamos unos datos de prueba
data = [
    {
        "id": 1,
        "name": "Antonio",
        "descripcion": "Corta"
    },
    {
        "id": 2,
        "name": "Hugo",
        "descripcion": "Menos corta"
    },
    {
        "id": 3,
        "name": "Paco",
        "descripcion": "Mas larga"
    },
    {
        "id": 4,
        "name": "Luis",
        "descripcion": "Extremandamente Larga"
    },
    {
        "id": 5,
        "name": "Maria",
        "descripcion": ""
    }
]

#Creamos otra lista pero con menos datos
data_cut = [
    {
        "id": 1,
        "name": "Antonio",
        "descripcion": "Corta"
    },
    {
        "id": 2,
        "name": "Hugo",
        "descripcion": "Menos corta"
    }
]

#Creamos una funcion para poner la logica del programa 
def descripciones(data):
    #Manejamos el caso si es que la lista llegara a estar vacia
    if not data:
        return []
    
    #Preguntamos si la longitud de la lista tiene menos de 3 elementos
    if(len(data)) < 3:
        print("La lista tiene menos de 3 elementos...")
        #El ejercicio no indica que hacer en caso de tener una cantidad menor, solo pide manejarla
    
    #Creamos dos bucles anidados, uno para iterar sobre las los "nodos" y otro para iterar sobre los datos de los nodos
    for i in range(len(data)):
        for j in range(i + 1, len(data)):
            #Preguntamos si la descripcion de la pocision adelante es mas larga
            if len(data[j]["descripcion"]) > len(data[i]["descripcion"]):
                #En caso de ser verdadera la condicion inicial, hacemos un "swap" de los datos para irlos ordenando de mayor a menor
                data[i], data[j] = data[j], data[i]
                #Se pueden emplear tecnicas mas avanzadas como el metodo "sort(key, reverse)" pero es mas complejo y menos legible para un desarrollador que recien va entrando

    #Regregamos solo los 3 primeros elemenos de la data
    return data[:3]

if __name__ == "__main__":
    print("CASO NORMAL")
    print(descripciones(data))

    print("LISTA VACIA")
    print(descripciones([]))

    print("LISTA CON MENOS DE 3 ELEMENTOS")
    print(descripciones(data_cut))