<?php

namespace App\Traits;

use Illuminate\Http\Request;

trait DataTableTrait
{
    protected function getDataTableData($query, Request $request, array $columns, $searchFields = null, callable $transform = null)
    {
        $draw = $request->get('draw', 1);
        $start = $request->get('start', 0);
        $length = $request->get('length', 25);
        $order = $request->get('order', []);
        $search = $request->get('search', []);
        $searchValue = $search['value'] ?? '';

        $recordsTotal = $query->count();
        $query = $query->skip($start)->take($length);

        if ($searchValue) {
            $searchFields = $searchFields ?? $columns;
            $query->where(function ($q) use ($searchFields, $searchValue) {
                foreach ($searchFields as $i => $field) {
                    if ($i === 0) {
                        $q->where($field, 'like', "%{$searchValue}%");
                    } else {
                        $q->orWhere($field, 'like', "%{$searchValue}%");
                    }
                }
            });
        }

        if (!empty($order)) {
            foreach ($order as $o) {
                $colIndex = $o['column'];
                $dir = $o['dir'] ?? 'desc';
                if (isset($columns[$colIndex]) && $columns[$colIndex]) {
                    $query->orderBy($columns[$colIndex], $dir);
                }
            }
        }

        $data = $query->get();

        if ($transform) {
            $data = $data->map($transform);
        }

        return response()->json([
            'draw' => (int) $draw,
            'recordsTotal' => $recordsTotal,
            'recordsFiltered' => $recordsTotal,
            'data' => $data,
        ]);
    }
}
