<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Productividad extends Model
{
    use HasFactory;

    protected $table = 'productividad';

    protected $fillable = [
        'personal_control_id',
        'fecha',
        'total_conductor',
        'total_vehiculos',
        'total_acompanante'
    ];

    public function personalControl()
    {
        return $this->belongsTo(PersonalControl::class, 'personal_control_id');
    }

    // 🎯 NUEVO MÉTODO ESTÁTICO DE REGISTRO
   public static function logAction($personalControlId, $columnToIncrement)
    {
        $today = now()->toDateString(); // Obtiene la fecha actual (Y-m-d)

        // 1. Definir los atributos clave (la "llave" del registro diario)
        $attributes = [
            'personal_control_id' => $personalControlId,
            'fecha' => $today
        ];

        // 2. Intentar INCREMENTAR directamente en la base de datos.
        // Si el registro ya existe, esto lo sumará correctamente.
        $incremented = self::where($attributes)->increment($columnToIncrement, 1);

        // 3. Si $incremented es 0, significa que la fila no existía.
        if (!$incremented) {
            // Valores de inicialización
            $initialValues = [
                'total_conductor' => 0,
                'total_vehiculos' => 0,
                'total_acompanante' => 0,
            ];
            
            // Creamos el registro con 1 en la columna que corresponde.
            $createData = array_merge($attributes, $initialValues, [
                $columnToIncrement => 1 // Inicializamos el contador a 1
            ]);

            self::create($createData);
        }
        
        // El comportamiento deseado (crear si no existe, actualizar si existe) está cubierto.
    }
}