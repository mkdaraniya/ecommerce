<?php

namespace App\Http\Controllers;

use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Routing\Controller as BaseController;

class Controller extends BaseController
{
    use AuthorizesRequests, ValidatesRequests;

    protected function successResponse($data = null, $message = 'Success', $code = 200)
    {
        return response()->json([
            'success' => true,
            'message' => __($message),
            'data' => $data,
        ], $code);
    }

    protected function errorResponse($message = 'Error', $code = 400, $errors = null)
    {
        $response = ['success' => false, 'message' => __($message)];
        if ($errors) {
            $response['errors'] = $errors;
        }
        return response()->json($response, $code);
    }

    protected function getEditButton($url, $title = 'Edit')
    {
        return '<button class="btn btn-sm btn-warning edit-btn" data-url="' . $url . '" data-title="' . __($title) . '" title="' . __($title) . '"><i class="bi bi-pencil"></i></button>';
    }

    protected function getViewButton($url, $title = 'View')
    {
        return '<button class="btn btn-sm btn-info text-white view-btn" data-url="' . $url . '" data-title="' . __($title) . '" title="' . __($title) . '"><i class="bi bi-eye"></i></button>';
    }

    protected function getDeleteButton($url, $message = null)
    {
        $msg = $message ? __($message) : __('Are you sure you want to delete this?');
        return '<button class="btn btn-sm btn-danger delete-btn" data-url="' . $url . '" data-message="' . $msg . '" title="' . __('Delete') . '"><i class="bi bi-trash"></i></button>';
    }

    protected function getActionButtons($editUrl = null, $deleteUrl = null, $viewUrl = null)
    {
        $html = '<div class="d-flex gap-1 justify-content-center">';
        if ($viewUrl) {
            $html .= $this->getViewButton($viewUrl);
        }
        if ($editUrl) {
            $html .= $this->getEditButton($editUrl);
        }
        if ($deleteUrl) {
            $html .= $this->getDeleteButton($deleteUrl);
        }
        return $html . '</div>';
    }

    protected function getStatusBadge($status, $activeValues = ['active', 'published', 'approved', 'completed', 'delivered'], $inactiveValues = ['inactive', 'draft', 'pending', 'rejected', 'cancelled'])
    {
        if (in_array($status, $activeValues)) {
            return '<span class="badge bg-success">' . __(ucfirst($status)) . '</span>';
        }
        if (in_array($status, $inactiveValues)) {
            return '<span class="badge bg-warning text-dark">' . __(ucfirst($status)) . '</span>';
        }
        return '<span class="badge bg-secondary">' . __(ucfirst($status)) . '</span>';
    }

    protected function getBooleanBadge($value)
    {
        if ($value) {
            return '<span class="badge bg-success">' . __('Yes') . '</span>';
        }
        return '<span class="badge bg-danger">' . __('No') . '</span>';
    }

    protected function getToggleSwitch($url, $field, $value, $id)
    {
        $checked = $value ? 'checked' : '';
        return '<div class="form-check form-switch d-inline-block m-0">
            <input class="form-check-input status-toggle" type="checkbox" ' . $checked . '
                data-url="' . $url . '"
                data-field="' . $field . '"
                data-id="' . $id . '">
        </div>';
    }

    protected function formatDate($date, $format = 'M d, Y h:i A')
    {
        if (!$date) return '-';
        try {
            return \Carbon\Carbon::parse($date)->format($format);
        } catch (\Exception $e) {
            return $date;
        }
    }

    protected function tryCatch($callback, $errorMessage = 'Something went wrong')
    {
        try {
            return $callback();
        } catch (\Illuminate\Validation\ValidationException $e) {
            throw $e;
        } catch (\Illuminate\Auth\Access\AuthorizationException $e) {
            return $this->errorResponse($e->getMessage() ?: 'Unauthorized', 403);
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return $this->errorResponse('Resource not found', 404);
        } catch (\Exception $e) {
            \Log::error($errorMessage . ': ' . $e->getMessage(), ['trace' => $e->getTraceAsString()]);
            return $this->errorResponse($errorMessage, 500);
        }
    }
}
