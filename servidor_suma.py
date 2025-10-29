from xmlrpc.server import SimpleXMLRPCServer

# Función remota
def sumar(a, b):
    print(f"Solicitud recibida: sumar({a}, {b})")
    return a + b

# Crear servidor en localhost:8000
server = SimpleXMLRPCServer(("localhost", 8000))
print("Servidor XML-RPC escuchando en http://localhost:8000 ...")

# Registrar la función
server.register_function(sumar, "sumar")

# Mantener el servidor en ejecución
server.serve_forever()
