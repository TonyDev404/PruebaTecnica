import pandas as pd

import json
import os

from pathlib import Path

#Almacenamos todo el proceso en una funcion principal para dividir responsabilidades
def generar_informe(file):
    #Abrimos el archivo con Pandas, tambien se puede con la libreria csv que viene por defecto
    #pero Pandas es mas amigable para desarrolladores no tan experimentados
    try:
        df = pd.read_csv(file)

        #Con la propiedad len, le pasamos el Data Frame con la columna (en este caso id) que tengamos certeza que siempre va a tener un valor (es decir, no puede ser nulo o vacio) y contamos los registros para almacenarlos en la variable
        registros = len(df["id"])

        #Declaramos 3 contadores para los estados. Uno para 'activo', otro para 'inactivo' y el ulimo para la descripcion
        activo = 0
        inactivo = 0
        descripcion = 0
        
        #Hacemos un bucle for sobre la columna "estado" y validamos si es "activo" o "inactivo" y vamos sumando la cuenta en sus respectivos contadores
        for estado in df["estado"]:
            if(estado == "activo" ):
                activo += 1
            else:
                inactivo += 1
            
        #Hacemos otro bucle para revisar los registros que NO tengan contenido en "descripcion"
        
        for desc in df["descripcion"]:
            #Usamos insa para detectar los valores faltantes en las celdas del data frame
            if pd.isna(desc) or desc == '':
                descripcion += 1
        
        #Creamos un diccionario con los parametros necesario
        data = {
            "total_registros": registros,
            "estado": {
                "activo": activo,
                "inactivo": inactivo
            },
            "sin_descripcion": descripcion
        }

        #Convertimos a JSON 
        json_data = json.dumps(data, indent=4)

        #Imprimimos el JSON
        print(json_data)

    except Exception as e:
        print(f"Error al leer el archivo: {e}") # Hacemos un manejo de errores para saber de forma general si no se puede leer el archivo


if __name__ == "__main__":
    pathFile = input("Ingrese la direccion del archivo que quiere verificar (usar doble '\\'): ")

    #Importamos pathlib y extraemos la extension del archivo
    file = Path(pathFile)

    #Validamos que exista el archivo y que la extension sea '.csv'
    if(os.path.exists(pathFile) and file.suffix == '.csv'):
        generar_informe(pathFile)
    elif(os.path.exists(pathFile) == False):
        #Si no existe el archivo, lanzamos este error
        print("El archivo seleccionado no esta en formato CSV, por favor intente de nuevo...")
    elif(file.suffix != '.csv'):
        #Si la extension no es .csv, lanzamos el error
        print("El archivo no esta en formato CSV")