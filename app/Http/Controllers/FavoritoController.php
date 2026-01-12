<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Peliculas;
use App\Models\Profile;
use Illuminate\Support\Facades\DB; // Esencial para manejar la tabla favoritos
use Illuminate\Support\Facades\Log;

class FavoritoController extends Controller
{
    /**
     * Obtener el ID del perfil activo desde la sesión.
     * Creamos este método privado para no repetir código.
     */
    private function getActiveProfileId()
    {
        return session('active_profile_id');
    }

    /**
     * Muestra la lista de favoritos del perfil actual
     */
    public function index()
    {
        try {
            $perfilId = $this->getActiveProfileId();

            if (!$perfilId) {
                return redirect()->route('profiles.index');
            }

            $activeProfile = Profile::find($perfilId);

            // Buscamos los IDs de las películas en la tabla SQL de favoritos
            $peliculaIds = DB::table('favoritos')
                ->where('perfil_id', $perfilId)
                ->pluck('pelicula_id');

            // Obtenemos la información de las películas desde la tabla de Peliculas
            $favoritos = Peliculas::whereIn('id', $peliculaIds)->get();

            // Marcamos como favoritas para que el botón se muestre correctamente
            foreach ($favoritos as $pelicula) {
                $pelicula->is_favorite = true;
            }

            return view('favoritos', [
                'peliculas' => $favoritos,
                'activeProfile' => $activeProfile
            ]);

        } catch (\Exception $e) {
            Log::error("Error al obtener favoritos: " . $e->getMessage());
            return redirect()->route('home')->with('error', 'Error al cargar favoritos');
        }
    }

    /**
     * Agregar a favoritos
     */
    public function store(Request $request, $peliculaId)
    {
        try {
            $perfilId = $this->getActiveProfileId();

            if (!$perfilId) {
                return response()->json(['error' => 'Debes seleccionar un perfil'], 403);
            }

            // 1. Verificar si la película existe
            $pelicula = Peliculas::find($peliculaId);
            if (!$pelicula) {
                return response()->json(['error' => 'La película no existe'], 404);
            }

            // 2. Verificar si ya es favorita (Para evitar duplicados)
            $existe = DB::table('favoritos')
                ->where('perfil_id', $perfilId)
                ->where('pelicula_id', $peliculaId)
                ->exists();

            if ($existe) {
                return response()->json(['message' => 'Ya está en favoritos'], 200);
            }

            // 3. Insertar en la tabla SQL
            DB::table('favoritos')->insert([
                'perfil_id' => $perfilId, // Guardamos el ID de Mongo como String
                'pelicula_id' => $peliculaId,
                'created_at' => now(),
                'updated_at' => now()
            ]);

            return response()->json(['message' => 'Agregado con éxito'], 201);

        } catch (\Exception $e) {
            Log::error("Error al guardar favorito: " . $e->getMessage());
            return response()->json(['error' => 'No se pudo guardar'], 500);
        }
    }

    /**
     * Eliminar de favoritos
     */
    public function destroy($peliculaId)
    {
        try {
            $perfilId = $this->getActiveProfileId();

            if (!$perfilId) {
                return response()->json(['error' => 'Perfil no seleccionado'], 403);
            }

            // Eliminamos el registro que coincida con el perfil y la película
            $borrado = DB::table('favoritos')
                ->where('perfil_id', $perfilId)
                ->where('pelicula_id', $peliculaId)
                ->delete();

            if ($borrado) {
                return response()->json(['message' => 'Eliminado de favoritos']);
            }

            return response()->json(['message' => 'No se encontró en favoritos'], 404);

        } catch (\Exception $e) {
            Log::error("Error al eliminar favorito: " . $e->getMessage());
            return response()->json(['error' => 'No se pudo eliminar'], 500);
        }
    }

    /**
     * Verificar si una película es favorita (usado por el botón al cargar)
     */
    public function check($peliculaId)
    {
        $perfilId = $this->getActiveProfileId();
        
        if (!$perfilId) return response()->json(['is_favorite' => false]);

        $isFavorite = DB::table('favoritos')
            ->where('perfil_id', $perfilId)
            ->where('pelicula_id', $peliculaId)
            ->exists();

        return response()->json(['is_favorite' => $isFavorite]);
    }
}

