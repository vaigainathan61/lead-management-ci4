<?php namespace App\Controllers;


use CodeIgniter\RESTful\ResourceController;
use App\Models\LeadModel;
use App\Services\LeadService;
use PhpOffice\PhpSpreadsheet\IOFactory;


class LeadController extends ResourceController
{
protected $modelName = LeadModel::class;
protected $format = 'json';
protected $leadService;


public function __construct()
{
$this->leadService = new LeadService();
}


// GET /leads
public function index()
{
$req = $this->request->getGet();
$builder = $this->model->builder();


if (!empty($req['status'])) $builder->where('status', $req['status']);
if (!empty($req['enquiry_for'])) $builder->where('enquiry_for', $req['enquiry_for']);
if (!empty($req['agent_name'])) $builder->like('agent_name', $req['agent_name']);
if (!empty($req['from'])) $builder->where('created_date >=', $req['from']);
if (!empty($req['to'])) $builder->where('created_date <=', $req['to']);


$builder->orderBy('updated_date', 'DESC');


$results = $builder->get()->getResultArray();
return $this->respond(['data' => $results]);
}


// PUT /leads/{id}
public function update($id = null)
{
$input = $this->request->getJSON(true);
if (!$id) return $this->fail('ID required', 400);


$lead = $this->model->find($id);
if (!$lead) return $this->failNotFound('Lead not found');


$allowed = ['customer_name','mobile_number','enquiry_for','status','rejection_reason','agent_id','agent_name'];
$update = [];
foreach ($allowed as $f) {
if (isset($input[$f])) $update[$f] = $input[$f];
}


if (isset($update['status']) && $update['status'] === 'rejected') {
if (empty($update['rejection_reason'])) {
return $this->failValidationError('rejection_reason required when status is rejected');
}
} else {
if (isset($update['status']) && $update['status'] !== 'rejected') {
$update['rejection_reason'] = null;
}
}
$sheet = $spreadsheet->getActiveSheet