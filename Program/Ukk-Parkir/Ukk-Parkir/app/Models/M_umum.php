<?php

namespace App\Models;
use CodeIgniter\Model;

class M_umum extends Model
{

	public function tampil ($table, $by) {
		return $this->db->table($table)
		->where('status', 0)
		->orderby($by, 'desc')
		->get()
		->getResult();
	}
  public function join($table, $table2, $on, $status = 0) {
    return $this->db->table($table)
    ->join($table2, $on)
        ->where("$table.status", $status) // Gunakan nama tabel untuk menghindari ambiguitas
        ->get()
        ->getResult();
      }

      public function joinFourTables($table1, $table2, $table3, $table4, $on1, $on2, $on3, $status = 0) {
        return $this->db->table($table1)
        ->join($table2, $on1) // Join tabel pertama dan kedua
        ->join($table3, $on2) // Join tabel ketiga
        ->join($table4, $on3) // Join tabel keempat
        ->where("$table1.status", $status) // Gunakan nama tabel untuk menghindari ambiguitas
        ->get()
        ->getResult();
      }

      public function jointiga($table1, $table2, $table3, $on1, $on2, $status = 0) {
        return $this->db->table($table1)
        ->join($table2, $on1) // Join tabel pertama dan kedua
        ->join($table3, $on2) // Join tabel ketiga
        ->where("$table1.status", $status) // Gunakan nama tabel untuk menghindari ambiguitas
        ->get()
        ->getResult();
      }



      public function filter($table, $table2, $on, $filter1, $filter2, $awal, $akhir)
      {
        return $this->db->table($table) 
        ->join($table2, $on)
        ->where($filter1, $awal) 
        ->where($filter2, $akhir) 
        ->get()
        ->getResult();
      }
      public function joinw ($table, $table2, $on, $w){
        return $this->db->table($table)
        ->join($table2,$on)
        ->where($w)
        ->get()
        ->getRow();
      }
      public function input ($table, $data){
        return $this->db->table($table)->insert($data);
      }
      public function hapus ($table, $where){
        return $this->db->table($table)->delete($where);
      }
      public function getWhere ($table, $where){
        return $this->db->table($table)->getWhere($where)->getRow();
      }
      public function edit ($table, $data, $where){
        return $this->db->table($table)->update($data, $where);
      }
      public function detail($table, $where)
      {
        return $this->db->table($table)->getWhere($where)->getRow();
      }

      public function getInvoiceWithCustomer()
      {
        return $this->db->table('invoice')
        ->select('invoice.*, customers.nama_perusahaan')
        ->join('customers', 'customers.id = invoice.customer_id')
        ->where('invoice.deleted_at', null)
        ->get()
        ->getResult();
      }



    }