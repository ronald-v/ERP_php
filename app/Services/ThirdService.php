<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Cache;

class ThirdService
{
    // Mapa API -> columna BD (ajústalo a tu esquema real)
    private array $map = [
        'CompanyCode'                 => 'CODIGOEMPRESA',
        'Id010DocumentType'           => 'ID010TIPODOCUMENTO',
        'NitThree'                    => 'NITTERCERO',
        'CheckDigit'                  => 'DIGITODEVERIFICACION',
        'AlternateCodeThird'          => 'CODIGOALTERNOTERCERO',
        'Id011TypePerson'             => 'ID011TIPOPERSONA',
        'FirstName'                   => 'PRIMERNOMBRE',
        'SecondName'                  => 'OTRONOMBRE',
        'FirstLastName'               => 'PRIMERAPELLIDO',
        'SecondLastName'              => 'SEGUNDOAPELLIDO',
        'DateIssuanceCertificate'     => 'FECHAEXPEDICIONCEDULA',
        'Id001CityExpeditionCedula'   => 'ID001CIUDADEXPEDICIONCEDULA',
        'Id004CountryExpeditionCertificate'=> 'ID004PAISEXPEDICIONCEDULA',
        'Id005DepartmentIssuanceCertificate'=> 'ID005DEPARTAMENTOEXPEDICIONCEDULA',
        'Id012MunicipioIssuanceCedula'=> 'ID012MUNICIPIOEXPEDICIONCEDULA',
        'BusinessName'                => 'RAZONSOCIAL',
        'CommercialNameThird'         => 'NOMBRECOMERCIALTERCERO',
        'SiglateThird'                => 'SIGLATERCERO',
        'Id006TypeCompany'            => 'ID006TIPOSOCIEDAD',
        'Id003Nature'                 => 'ID003NATURALEZA',
        'Id013EconomicSector'         => 'ID013SECTORECONOMICO',
        'Id004Country'                => 'ID004PAIS',
        'Id005Department'             => 'ID005DEPARTAMENTO',
        'Id012Municipality'           => 'ID012MUNICIPIO',
        'Id001City'                   => 'CIUDAD',
        'Direction'                   => 'DIRECCION',
        'Telephone1'                  => 'TELEFONO1',
        'Telephone2'                  => 'TELEFONO2',
        'Email'                       => 'CORREOELECTRONICO',
        'PostalCode'                  => 'CODIGOPOSTAL',
        'Website'                     => 'WEBSITE',
        'LatitudeCoordinate'          => 'COORDENADALATITUD',
        'CoordinateLongitude'         => 'COORDENADALONGITUD',
        'CoordinateAltitude'          => 'COORDENADAALTITUD',
        'MilitaryNumLiberty'          => 'NUMLIBRETAMILITAR',
        'ProfessionalNumber'          => 'NUMMATRICULAPROFESIONAL',
        'Position'                    => 'CARGO',
        'AdmissionDate'               => 'FECHAINGRESO',
        'NitRelated'                  => 'NITRELACIONADO',
        'Observation'                 => 'OBSERVACION',
        'Activestate'                 => 'ESTADOACTIVO',
    ];

    private function filterPayload(array $payload): array
    {
        $filtered = [];
        foreach ($this->map as $apiField => $dbCol) {
            if (array_key_exists($apiField, $payload) && $payload[$apiField] !== null) {
                $filtered[$dbCol] = $payload[$apiField];
            }
        }
        return $filtered;
    }

    public function cu(array $payload): array
    {
        $opt = (int)($payload['opt'] ?? 0);
        if (!in_array($opt, [1,2], true)) {
            return [false, 'Opción inválida'];
        }

        $data = $this->filterPayload($payload);
        if (empty($data)) {
            return [false, 'Sin campos válidos'];
        }

        if ($opt === 1) {
            // INSERT dinámico
            $cols = implode(',', array_keys($data));
            $qs   = implode(',', array_fill(0, count($data), '?'));
            $sql  = "INSERT INTO tbtercero ({$cols}) VALUES ({$qs})";
            DB::insert($sql, array_values($data));
            return [true, 'Creado'];
        }

        // UPDATE dinámico - requiere 'id'
        $id = $payload['id'] ?? null;
        if (!$id) return [false, 'id requerido para actualizar'];

        $set = implode(',', array_map(fn($c) => "{$c} = ?", array_keys($data)));
        $sql = "UPDATE tbtercero SET {$set} WHERE id = ?";
        $bind = array_values($data);
        $bind[] = $id;

        $count = DB::update($sql, $bind);
        return [$count > 0, $count > 0 ? 'Actualizado' : 'Sin cambios'];
    }

    public function getList(int $opt, string $nitThree)
    {
        $key = "third:list:{$opt}:{$nitThree}";
        return Cache::remember($key, 120, function () use ($opt, $nitThree) {
            switch ($opt) {
                case 1:
                    return DB::select(
                        "SELECT D.IDDATOTABLABASICA AS id, D.NOMBREDATO AS Val
                         FROM tbterceroresponsabilidadtributaria R
                         LEFT JOIN (SELECT * FROM tbdatostablasbasicas WHERE IDTABLABASICA = 'ID019RESPONSABILIDADTRIBUTARIA') D
                         ON R.ID019RESPONSABILIDADTRIBUTARIA = D.IDDATOTABLABASICA
                         WHERE NITTERCERO = ?", [$nitThree]
                    );
                case 2:
                    return DB::select(
                        "SELECT D.IDDATOTABLABASICA AS id, D.NOMBREDATO AS Val
                         FROM tbtercerosobligadosaduaneros R
                         LEFT JOIN (SELECT * FROM tbdatostablasbasicas WHERE IDTABLABASICA = 'ID020OBLIGADOSADUANEROS') D
                         ON R.ID020OBLIGADOSADUANEROS = D.IDDATOTABLABASICA
                         WHERE NITTERCERO = ?", [$nitThree]
                    );
                case 3:
                    return DB::select(
                        "SELECT D.IDDATOTABLABASICA AS id, D.NOMBREDATO AS Val
                         FROM tbterceropertenecea R
                         LEFT JOIN (SELECT * FROM tbdatostablasbasicas WHERE IDTABLABASICA = 'ID018GRUPOPERTENECETERCERO') D
                         ON R.ID018GRUPOPERTENECETERCERO = D.IDDATOTABLABASICA
                         WHERE NITTERCERO = ?", [$nitThree]
                    );
                case 4:
                    return DB::select("SELECT * FROM tbterceroimagen WHERE NITTERCERO = ?", [$nitThree]);
                default:
                    return [];
            }
        });
    }

    public function deleteList(int $opt, string $id, string $nitThree): bool
    {
        return match ($opt) {
            1 => DB::delete('DELETE FROM tbterceroresponsabilidadtributaria WHERE ID019RESPONSABILIDADTRIBUTARIA = ? AND NITTERCERO = ?', [$id, $nitThree]) > 0,
            2 => DB::delete('DELETE FROM tbtercerosobligadosaduaneros WHERE ID020OBLIGADOSADUANEROS = ? AND NITTERCERO = ?', [$id, $nitThree]) > 0,
            3 => DB::delete('DELETE FROM tbterceropertenecea WHERE ID018GRUPOPERTENECETERCERO = ? AND NITTERCERO = ?', [$id, $nitThree]) > 0,
            4 => DB::delete('DELETE FROM tbterceroimagen WHERE IDIMAGEN = ? AND NITTERCERO = ?', [$id, $nitThree]) > 0,
            default => false
        };
    }

    public function getThird(string $id)
    {
        $key = "third:{$id}";
        return Cache::remember($key, 120, function () use ($id) {
            $rows = DB::select('CALL SP_getThird(?)', [$id]);
            return $rows[0] ?? null;
        });
    }
}
