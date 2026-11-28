<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;

class Usuario extends Authenticatable
{
    protected $table = 'usuario';
    protected $primaryKey = 'id_usu';
    public $timestamps = false;
    protected $guarded = ['id_usu'];
    protected $hidden = ['usu_clave'];

    /**
     * Legacy rows store an MD5 hash (32 hex chars); accounts created going
     * forward get a bcrypt hash from RegisterController/UsuarioController.
     * AuthenticatesLegacyPasswords rehashes MD5 -> bcrypt on first successful login.
     */
    public function getAuthPassword(): string
    {
        return $this->usu_clave;
    }

    public function isLegacyPasswordHash(): bool
    {
        return strlen($this->usu_clave) === 32 && ctype_xdigit($this->usu_clave);
    }

    /** @var array<string, Permisos>|null permissions keyed by page slug, loaded once per request */
    private ?array $permisosPorPagina = null;

    private $menuCache = null;

    public function puedeAcceder(string $modulo, string $accion): bool
    {
        // Listings call this once per row and action, so load the whole
        // group's permission matrix in a single query and reuse it.
        $this->permisosPorPagina ??= Permisos::query()
            ->join('paginas', 'paginas.id_pag', '=', 'permisos.id_pag')
            ->where('permisos.id_grupo', $this->id_grupo)
            ->get(['paginas.pag_direc', 'permisos.leer', 'permisos.insertar', 'permisos.editar', 'permisos.borrar'])
            ->keyBy('pag_direc')
            ->all();

        $permiso = $this->permisosPorPagina[$modulo] ?? null;

        if (! $permiso) {
            return false;
        }

        return (bool) match ($accion) {
            'leer' => $permiso->leer,
            'insertar' => $permiso->insertar,
            'editar' => $permiso->editar,
            'borrar' => $permiso->borrar,
            default => false,
        };
    }

    /**
     * Sidebar data: modules and pages this user's group can read, mirroring
     * the legacy toolbar_lte.php query against v_permisos.
     */
    public function menu()
    {
        return $this->menuCache ??= Modulos::whereHas('paginas.permisos', function ($q) {
            $q->where('id_grupo', $this->id_grupo)->where('leer', true);
        })
            ->with(['paginas' => function ($q) {
                $q->whereHas('permisos', function ($q2) {
                    $q2->where('id_grupo', $this->id_grupo)->where('leer', true);
                })->orderBy('id_pag');
            }])
            ->orderBy('id_modulo')
            ->get();
    }

    public function estado()
    {
        return $this->belongsTo(\App\Models\Estado::class, 'id_estado', 'id_estado');
    }

    public function funcionario()
    {
        return $this->belongsTo(\App\Models\Funcionario::class, 'id_funcionario', 'id_funcionario');
    }

    public function grupo()
    {
        return $this->belongsTo(\App\Models\Grupo::class, 'id_grupo', 'id_grupo');
    }

    public function sucursal()
    {
        return $this->belongsTo(\App\Models\Sucursal::class, 'id_sucursal', 'id_sucursal');
    }

    public function ajustes()
    {
        return $this->hasMany(\App\Models\Ajuste::class, 'id_usu', 'id_usu');
    }

    public function aperturacierrecajas()
    {
        return $this->hasMany(\App\Models\Aperturacierrecaja::class, 'id_usu', 'id_usu');
    }

    public function cobros()
    {
        return $this->hasMany(\App\Models\Cobros::class, 'id_usu', 'id_usu');
    }

    public function controlCalidades()
    {
        return $this->hasMany(\App\Models\ControlCalidad::class, 'id_usu', 'id_usu');
    }

    public function diagnosticos()
    {
        return $this->hasMany(\App\Models\Diagnostico::class, 'id_usu', 'id_usu');
    }

    public function facturaCompras()
    {
        return $this->hasMany(\App\Models\FacturaCompra::class, 'id_usu', 'id_usu');
    }

    public function facturas()
    {
        return $this->hasMany(\App\Models\Factura::class, 'id_usu', 'id_usu');
    }

    public function garantias()
    {
        return $this->hasMany(\App\Models\Garantia::class, 'id_usu', 'id_usu');
    }

    public function gestMateriales()
    {
        return $this->hasMany(\App\Models\GestMaterial::class, 'id_usu', 'id_usu');
    }

    public function notaCreditocompes()
    {
        return $this->hasMany(\App\Models\NotaCreditocomp::class, 'id_usu', 'id_usu');
    }

    public function notaDebitocompes()
    {
        return $this->hasMany(\App\Models\NotaDebitocomp::class, 'id_usu', 'id_usu');
    }

    public function ordCompras()
    {
        return $this->hasMany(\App\Models\OrdCompra::class, 'id_usu', 'id_usu');
    }

    public function ordenTrabajos()
    {
        return $this->hasMany(\App\Models\OrdenTrabajo::class, 'id_usu', 'id_usu');
    }

    public function pedidos()
    {
        return $this->hasMany(\App\Models\Pedido::class, 'id_usu', 'id_usu');
    }

    public function presupuestos()
    {
        return $this->hasMany(\App\Models\Presupuesto::class, 'id_usu', 'id_usu');
    }

    public function recepciones()
    {
        return $this->hasMany(\App\Models\Recepcion::class, 'id_usu', 'id_usu');
    }

    public function remisiones()
    {
        return $this->hasMany(\App\Models\Remision::class, 'id_usu', 'id_usu');
    }

    public function trabajosRealizados()
    {
        return $this->hasMany(\App\Models\TrabajosRealizados::class, 'id_usu', 'id_usu');
    }
}
