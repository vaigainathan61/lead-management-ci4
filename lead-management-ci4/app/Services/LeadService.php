<?php namespace App\Services;


use App\Models\LeadModel;
use Exception;
use CodeIgniter\Database\BaseBuilder;


class LeadService
{
protected $model;
protected $db;


public function __construct()
{
$this->model = new LeadModel();
$this->db = \\Config\\Database::connect();
}


// Generate leadId LDYYYYMMDD-XXX where XXX increments per-day
public function generateLeadId()
{
$date = date('Ymd');
$prefix = "LD{$date}-";


// safer counter approach using a simple counter table would be ideal; for assignment we search last
$builder = $this->db->table($this->model->getTable());
$builder->select('leadId')->like('leadId', $prefix, 'after')->orderBy('id', 'DESC')->limit(1);
$row = $builder->get()->getRowArray();
if (!$row) {
$seq = 1;
} else {
$last = $row['leadId'];
$parts = explode('-', $last);
$seq = intval(end($parts)) + 1;
}
return sprintf('%s%03d', $prefix, $seq);
}


// Upsert by mobile_number
public function upsertByMobile(array $data)
{
if (empty($data['mobile_number'])) {
throw new Exception('mobile_number required');
}


// normalize mobile
$mobile = $this->normalizeMobile($data['mobile_number']);
$existing = $this->model->where('mobile_number', $mobile)->first();


if ($existing) {
// update
$updateData = array_intersect_key($data, array_flip($this->model->allowedFields));
$updateData['mobile_number'] = $mobile;
$updateData['updated_date'] = date('Y-m-d H:i:s');
$this->model->update($existing['id'], $updateData);
return ['action' => 'updated', 'id' => $existing['id']];
} else {
// insert
$leadId = $this->generateLeadId();
$insertData = array_intersect_key($data, array_flip($this->model->allowedFields));
$insertData['leadId'] = $leadId;
$insertData['mobile_number'] = $mobile;
$insertData['created_date'] = date('Y-m-d H:i:s');
$insertData['updated_date'] = date('Y-m-d H:i:s');
$newId = $this->model->insert($insertData);
}