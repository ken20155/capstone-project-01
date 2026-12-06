<?php

namespace App\Http\Controllers\Components\ParentBilling;

use App\Http\Controllers\Controller;
use App\Models\MainModel;
use App\Http\Controllers\Helpers\Helpers;

class ParentBilling extends Controller
{
    protected $model;
    protected $module;
    protected $session;

    public function __construct()
    {
        $this->model = new MainModel();
        $this->module = Helpers::last_segment();
        Helpers::getView('ParentBilling');
        $this->session = Helpers::session()['session'];
    }

    public static function js()
    {
        return ['js/parent-billing'];
    }

    private function parentId()
    {
        if (
            !isset($this->session['user_id']) ||
            !isset($this->session['user_role']) ||
            (int) $this->session['user_role'] !== 3
        ) {
            return null;
        }

        return (int) $this->session['user_id'];
    }

    private function jsonResponse($success, $msg, $data = [])
    {
        return response()->json([
            'success' => $success,
            'msg' => $msg,
            'data' => $data
        ]);
    }

    public function defaultPage()
    {
        $parentId = $this->parentId();

        if (!$parentId) {
            return redirect('/');
        }

        $children = $this->model->getResults(
            "SELECT
                child_id,
                first_name,
                middle_name,
                last_name,
                date_of_birth,
                sex
             FROM tbl_child_profiles
             WHERE user_id = ?
               AND status = 'Active'
             ORDER BY first_name ASC",
            [$parentId]
        );

        $data = [
            'children' => $children
        ];
        $d['body_content'] = view('pages.parent-billing', $data)->render();
        return $d;
    }

    /**
     * Retrieve billing records for a selected child.
     */
    public function getBillingList()
    {
        $parentId = $this->parentId();

        if (!$parentId) {
            return $this->jsonResponse(false, 'Unauthorized access.');
        }

        $post = Helpers::post();
        $childId = isset($post['child_id']) ? (int) $post['child_id'] : 0;

        if ($childId <= 0) {
            return $this->jsonResponse(false, 'Please select a child.');
        }

        // Verify that the child belongs to the logged-in parent.
        $child = $this->model->getRow(
            "SELECT child_id, first_name, middle_name, last_name
             FROM tbl_child_profiles
             WHERE child_id = ?
               AND user_id = ?
               AND status = 'Active'
             LIMIT 1",
            [$childId, $parentId]
        );

        if (!$child) {
            return $this->jsonResponse(false, 'Child record not found.');
        }

        $billings = $this->model->getResults(
            "SELECT
                b.billing_id,
                b.invoice_number,
                b.billing_date,
                b.due_date,
                b.subtotal,
                b.discount_amount,
                b.total_amount,
                b.status,
                b.remarks,
                COALESCE(p.total_paid, 0) AS total_paid,
                GREATEST(
                    b.total_amount - COALESCE(p.total_paid, 0),
                    0
                ) AS balance
             FROM tbl_billing b
             LEFT JOIN (
                SELECT
                    billing_id,
                    SUM(amount_paid) AS total_paid
                FROM tbl_payments
                WHERE status = 'Posted'
                GROUP BY billing_id
             ) p ON p.billing_id = b.billing_id
             WHERE b.child_id = ?
               AND b.user_id = ?
               AND b.status != 'Cancelled'
             ORDER BY b.billing_date DESC, b.billing_id DESC",
            [$childId, $parentId]
        );

        $summary = $this->model->getRow(
            "SELECT
                COUNT(b.billing_id) AS total_invoices,
                COALESCE(SUM(b.total_amount), 0) AS total_billed,
                COALESCE(SUM(
                    COALESCE(p.total_paid, 0)
                ), 0) AS total_paid,
                COALESCE(SUM(
                    GREATEST(
                        b.total_amount - COALESCE(p.total_paid, 0),
                        0
                    )
                ), 0) AS outstanding_balance
             FROM tbl_billing b
             LEFT JOIN (
                SELECT
                    billing_id,
                    SUM(amount_paid) AS total_paid
                FROM tbl_payments
                WHERE status = 'Posted'
                GROUP BY billing_id
             ) p ON p.billing_id = b.billing_id
             WHERE b.child_id = ?
               AND b.user_id = ?
               AND b.status != 'Cancelled'",
            [$childId, $parentId]
        );

        return $this->jsonResponse(true, 'Billing records retrieved successfully.', [
            'child' => $child,
            'summary' => $summary,
            'billings' => $billings
        ]);
    }

    /**
     * Retrieve one invoice, its itemized charges, and payment history.
     */
    public function getBillingDetails()
    {
        $parentId = $this->parentId();

        if (!$parentId) {
            return $this->jsonResponse(false, 'Unauthorized access.');
        }

        $post = Helpers::post();
        $billingId = isset($post['billing_id'])
            ? (int) $post['billing_id']
            : 0;

        if ($billingId <= 0) {
            return $this->jsonResponse(false, 'Invalid billing record.');
        }

        // Verify invoice ownership before retrieving its details.
        $billing = $this->model->getRow(
            "SELECT
                b.billing_id,
                b.child_id,
                b.invoice_number,
                b.billing_date,
                b.due_date,
                b.subtotal,
                b.discount_amount,
                b.total_amount,
                b.status,
                b.remarks,
                cp.first_name,
                cp.middle_name,
                cp.last_name,
                COALESCE(p.total_paid, 0) AS total_paid,
                GREATEST(
                    b.total_amount - COALESCE(p.total_paid, 0),
                    0
                ) AS balance
             FROM tbl_billing b
             INNER JOIN tbl_child_profiles cp
                ON cp.child_id = b.child_id
             LEFT JOIN (
                SELECT
                    billing_id,
                    SUM(amount_paid) AS total_paid
                FROM tbl_payments
                WHERE status = 'Posted'
                GROUP BY billing_id
             ) p ON p.billing_id = b.billing_id
             WHERE b.billing_id = ?
               AND b.user_id = ?
               AND cp.user_id = ?
             LIMIT 1",
            [$billingId, $parentId, $parentId]
        );

        if (!$billing) {
            return $this->jsonResponse(false, 'Invoice not found.');
        }

        $items = $this->model->getResults(
            "SELECT
                billing_item_id,
                description,
                quantity,
                unit_price,
                amount
             FROM tbl_billing_items
             WHERE billing_id = ?
             ORDER BY billing_item_id ASC",
            [$billingId]
        );

        $payments = $this->model->getResults(
            "SELECT
                payment_id,
                payment_reference,
                amount_paid,
                payment_method,
                payment_date,
                status,
                remarks
             FROM tbl_payments
             WHERE billing_id = ?
             ORDER BY payment_date DESC, payment_id DESC",
            [$billingId]
        );

        return $this->jsonResponse(true, 'Invoice details retrieved successfully.', [
            'billing' => $billing,
            'items' => $items,
            'payments' => $payments
        ]);
    }
}
