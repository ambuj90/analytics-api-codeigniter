<?php
/*
* database model file
*/

namespace App\Models;

use CodeIgniter\Model;

class WelcomeModel extends Model
{
	public function __construct()
	{
		parent::__construct();
		$this->db  = \Config\Database::connect();
	}
	/*
* create entry in table
*/
	function create_entry($data, $table_name)
	{

		$this->db->table($table_name)->insert($data);
		// return ($this->db()->affectedRows() != 1) ? false : true;

		return true;
	}

	/*
* get last entry from table
*/
	function getLast($table_name, $key)
	{
		$builder = $this->db->table($table_name);
		$builder->select('*');
		$builder->orderBy($table_name . '.' . $key, 'desc');
		$builder->limit(1, 0);

		$query = $builder->get();
		$arr = $query->getResultArray();
		if (sizeof($arr) > 0) {
			return $arr[0];
		} else {
			return NULL;
		}
	}
	function get_count($table_name, $where, $order_by, $groupBy, $like)
	{
		$builder = $this->db->table($table_name);
		$builder->select('*');
		if ($where != NULL) {
			$builder->where($where);
		}

		if ($groupBy != NULL) {
			$builder->groupBy($groupBy);
		}

		if ($order_by != NULL) {
			foreach ($order_by as $t1) {
				$builder->orderBy($t1['key'], $t1['value']);
			}
		}
		if ($like != NULL) {
			$builder->groupStart();
			$cnt = 0;
			foreach ($like as $t1) {
				if ($cnt == 0) {
					$builder->like($t1['key'], $t1['value'], 'both');
				} else {
					$builder->orLike($t1['key'], $t1['value'], 'both');
				}
				$cnt++;
			}
			$builder->groupEnd();
		}

		$query = $builder->get();


		return $query->getNumRows();
	}

	/*
* update entry in table
*/
	function update_query($data, $table_name, $inputs)
	{
		$builder = $this->db->table($table_name);
		$builder->where($inputs);
		$builder->update($data);


		return true;
	}


	/*
* get single entry from table
*/
	function get_entry_single($data, $table_name)
	{
		$builder = $this->db->table($table_name);
		$builder->select('*');
		$builder->where($data);


		$data = $builder->get();

		if ($data->getNumRows() > 0) {
			return $data->getRowArray();
		} else {
			return NULL;
		}
	}


	/*
* delete entry in table
*/
	function del_entry($data, $table_name)
	{
		$builder = $this->db->table($table_name);
		if ($data != null) {
			$builder->where($data);
		}
		$builder->delete();
	}
	/*
* delete entry in table
*/
	function clear_table($table_name)
	{
		$builder = $this->db->table($table_name);
		$builder->emptyTable($table_name);
	}
	function get_count2($table_name, $where, $join, $order_by, $groupBy, $like)
	{

		$builder = $this->db->table($table_name);
		$builder->select('*');
		if ($where != NULL) {
			$builder->where($where);
		}
		if ($join != NULL) {
			foreach ($join as $t1) {
				$builder->join($t1['key'], $t1['value']);
			}
		}
		if ($groupBy != NULL) {
			$builder->groupBy($groupBy);
		}

		if ($like != NULL) {
			$builder->groupStart();
			$cnt = 0;
			foreach ($like as $t1) {
				if ($cnt == 0) {
					$builder->like($t1['key'], $t1['value'], 'both');
				} else {
					$builder->orLike($t1['key'], $t1['value'], 'both');
				}
				$cnt++;
			}
			$builder->groupEnd();
		}


		if ($order_by != NULL) {
			foreach ($order_by as $t1) {
				$builder->orderBy($t1['key'], $t1['value']);
			}
		}


		$query = $builder->get();


		return $query->getNumRows();
	}
	/*
* get single entry from table by join
*/
	function get_entry_single1($data, $table_name, $join)
	{
		$builder = $this->db->table($table_name);
		$builder->select('*');
		$builder->where($data);
		if ($join != NULL) {
			foreach ($join as $t1) {
				$builder->join($t1['key'], $t1['value']);
			}
		}

		$data = $builder->get();

		if ($data->getNumRows() > 0) {
			return $data->getRowArray();
		} else {
			return NULL;
		}
	}



	/*
* get multiple entries condition wise
*/
	function get_entry_multiple($table_name, $where, $join, $limit, $order_by, $like, $groupBy)
{
	$builder = $this->db->table($table_name);
	$builder->select('*');

	// Only apply WHERE/LIKE conditions if any exist
	if (!empty($where) || !empty($like)) {
		$builder->groupStart(); // Begin grouping for where + like

		if (!empty($where)) {
			$builder->where($where);
		}

		if (!empty($like)) {
			$cnt = 0;
			$builder->groupStart(); // Group only LIKE conditions
			foreach ($like as $t1) {
				if (array_key_exists("typ", $t1) && $t1['typ'] === "not") {
					$builder->notLike($t1['key'], $t1['value']);
				} else {
					if ($cnt === 0) {
						$builder->like($t1['key'], $t1['value'], 'both');
					} else {
						$builder->orLike($t1['key'], $t1['value'], 'both');
					}
				}
				$cnt++;
			}
			$builder->groupEnd(); // End LIKE group
		}

		$builder->groupEnd(); // End overall WHERE + LIKE group
	}

	if (!empty($join)) {
		foreach ($join as $t1) {
			$builder->join($t1['key'], $t1['value']);
		}
	}

	if (!empty($groupBy)) {
		$builder->groupBy($groupBy);
	}

	if (!empty($order_by)) {
		foreach ($order_by as $t1) {
			$builder->orderBy($t1['key'], $t1['value']);
		}
	}

	if ($limit !== NULL) {
		$offset = $limit * 10;
		$builder->limit(10, $offset);
	}

	$query = $builder->get();
	return $query->getResultArray();
}

	function get_total_for_clmn($table_name, $where, $join, $limit, $order_by, $like, $groupBy,$column_name)
	{
		$builder = $this->db->table($table_name);
		if(strcmp($table_name,"pro_tbl")==0){
			$builder->select('
				COUNT(*) AS total_cnt, 
				ROUND(SUM(CAST(pro_rate AS DECIMAL(10, 2)) * CAST(pro_qty AS DECIMAL(10, 2))), 2) AS total_amt
			');
		}
		else {
			$builder->select('
				COUNT(*) AS total_cnt, 
				SUM(CAST('.$column_name.' AS DECIMAL(10, 2))) AS total_amt
			');
		}
		
		
		if ($where != NULL) {
			$builder->where($where);
		}

		if ($like != NULL) {
			$cnt = 0;
			foreach ($like as $t1) {
				if (
					array_key_exists("typ", $t1)
					&& strcmp($t1['typ'], "not") == 0
				) {
					$builder->notLike($t1['key'], $t1['value']);
				} else {
					if ($cnt == 0) {
						$builder->like($t1['key'], $t1['value'], 'both');
					} else {
						$builder->orLike($t1['key'], $t1['value'], 'both');
					}
				}
				$cnt++;
			}
		}

		if ($join != NULL) {
			foreach ($join as $t1) {
				$builder->join($t1['key'], $t1['value']);
			}
		}
		if ($groupBy != NULL) {
			$builder->groupBy($groupBy);
		}

		if ($order_by != NULL) {
			foreach ($order_by as $t1) {
				$builder->orderBy($t1['key'], $t1['value']);
			}
		}
		if ($limit != NULL) {
			$limit1 = $limit * 10;

			$builder->limit(10, $limit1);
		}
		$query = $builder->get();
		$result = $query->getRow();
		if($result!=NULL && $result->total_amt!=NULL){
			return [$result->total_cnt."",$result->total_amt.''];
		}
		else{
			return ["0","0.0"];
		}
	}

	/*
* get multiple entries condition wise
*/
	function get_entry_multiple1($table_name, $where, $join, $limit, $order_by, $like, $groupBy, $count)
	{
		$builder = $this->db->table($table_name);
		$builder->select('*');
		if ($where != NULL) {
			$builder->where($where);
		}
		if ($join != NULL) {
			foreach ($join as $t1) {
				$builder->join($t1['key'], $t1['value']);
			}
		}


		if ($like != NULL) {
			$cnt = 0;
			$builder->groupStart(); // Start group for LIKE conditions
			foreach ($like as $t1) {
				if (array_key_exists("typ", $t1) && $t1['typ'] === "not") {
					$builder->notLike($t1['key'], $t1['value']);
				} else {
					if ($cnt === 0) {
						$builder->like($t1['key'], $t1['value'], 'both');
					} else {
						$builder->orLike($t1['key'], $t1['value'], 'both');
					}
				}
				$cnt++;
			}
			$builder->groupEnd(); // End group for LIKE conditions
		}

		
		if ($groupBy != NULL) {
			$builder->groupBy($groupBy);
		}

		if ($order_by != NULL) {
			foreach ($order_by as $t1) {
				$builder->orderBy($t1['key'], $t1['value']);
			}
		}
		if ($limit != NULL) {
			$limit1 = $limit * ((int)$count);

			$builder->limit(((int)$count), $limit1);
		}
		$query = $builder->get();

		return $query->getResultArray();
	}

	/*
* method for creating tables if not exist
*/

	function create_tables()
	{
		$forge = \Config\Database::forge();

		// $forge->dropTable('order_tbl', true);
		// $forge->dropTable('lead_tbl', true);

		$forge->addField(array(
			'web_id' => array(
				'type' => 'INT',
				'constraint' => 5,
				'unsigned' => true,
				'auto_increment' => true
			),
			'web_link' => array(
				'type' => 'TEXT',
				'null' => true,
			),
			'web_script' => array(
				'type' => 'TEXT',
				'null' => true,
			),
			'web_timezone' => array(
				'type' => 'TEXT',
				'null' => true,
			),
			'web_user' => array(
				'type' => 'TEXT',
				'null' => true,
			),
			'web_datetime' => array(
				'type' => 'TEXT',
				'null' => true,
			)

		));
		$forge->addKey('web_id', true);
		$forge->createTable('web_tbl', true);

		
		$forge->addField(array(
			'plan_id' => array(
				'type' => 'INT',
				'constraint' => 5,
				'unsigned' => true,
				'auto_increment' => true
			),
			'plan_title' => array(
				'type' => 'TEXT',
				'null' => true,
			),
			'plan_price' => array(
				'type' => 'TEXT',
				'null' => true,
			),
			'plan_duration' => array(
				'type' => 'TEXT',
				'null' => true,
			),
			'plan_desc' => array(
				'type' => 'TEXT',
				'null' => true,
			),
			'plan_img' => array(
				'type' => 'TEXT',
				'null' => true,
			),
			'plan_type' => array(
				'type' => 'TEXT',
				'null' => true,
			),
			'plan_client' => array(
				'type' => 'TEXT',
				'null' => true,
			),
			'plan_inv' => array(
				'type' => 'TEXT',
				'null' => true,
			),
			'plan_curr' => array(
				'type' => 'TEXT',
				'null' => true,
			),
			'plan_features' => array(
				'type' => 'TEXT',
				'null' => true,
			),
			'plan_datetime' => array(
				'type' => 'TEXT',
				'null' => true,
			),
			'plan_cre_by' => array(
				'type' => 'TEXT',
				'null' => true,
			),
			'plan_cre_by1' => array(
				'type' => 'TEXT',
				'null' => true,
			)

		));
		$forge->addKey('plan_id', true);
		$forge->createTable('plan_tbl', true);


		$forge->addField(array(
			'user_id' => array(
				'type' => 'INT',
				'constraint' => 5,
				'unsigned' => true,
				'auto_increment' => true
			),
			'type' => array(
				'type' => 'TEXT',
				'null' => true,
			),
			'name' => array(
				'type' => 'TEXT',
				'null' => true,
			),
			'image' => array(
				'type' => 'TEXT',
				'null' => true,
			),
			'email' => array(
				'type' => 'TEXT',
				'null' => true,
			),
			'mobile' => array(
				'type' => 'TEXT',
				'null' => true,
			),
			'address_line1' => array(
				'type' => 'TEXT',
				'null' => true,
			),
			'address_line2' => array(
				'type' => 'TEXT',
				'null' => true,
			),
			'city' => array(
				'type' => 'TEXT',
				'null' => true,
			),
			'state' => array(
				'type' => 'TEXT',
				'null' => true,
			),
			'pincode' => array(
				'type' => 'TEXT',
				'null' => true,
			),
			'password' => array(
				'type' => 'TEXT',
				'null' => true,
			),
			'country' => array(
				'type' => 'TEXT',
				'null' => true,
			),
			'user_plan_name' => array(
				'type' => 'TEXT',
				'null' => true,
			),
			'user_plan_price' => array(
				'type' => 'TEXT',
				'null' => true,
			),
			'user_plan_dur' => array(
				'type' => 'TEXT',
				'null' => true,
			),
			'user_plan_date' => array(
				'type' => 'TEXT',
				'null' => true,
			),
			'user_bal' => array(
				'type' => 'TEXT',
				'null' => true,
			),
			'user_cre_datetime' => array(
				'type' => 'DATETIME',
				'null' => true,
			),
			'user_cre_by' => array(
				'type' => 'TEXT',
				'null' => true,
			)

		));
		$forge->addKey('user_id', true);
		$forge->createTable('user_tbl', true);


		
		$forge->addField(array(
			'notification_id' => array(
				'type' => 'INT',
				'constraint' => 5,
				'unsigned' => true,
				'auto_increment' => true
			),
			'title' => array(
				'type' => 'TEXT',
				'null' => true,
			),
			'desc' => array(
				'type' => 'TEXT',
				'null' => true,
			),
			'noti_type' => array(
				'type' => 'TEXT',
				'null' => true,
			),
			'route' => array(
				'type' => 'TEXT',
				'null' => true,
			),
			'datetime' => array(
				'type' => 'TEXT',
				'null' => true,
			),
			'noti_user' => array(
				'type' => 'TEXT',
				'null' => true,
			),
			'noti_user1' => array(
				'type' => 'TEXT',
				'null' => true,
			)

		));
		$forge->addKey('notification_id', true);
		$forge->createTable('notification_tbl', true);

		$forge->addField(array(
			'token_id' => array(
				'type' => 'INT',
				'constraint' => 5,
				'unsigned' => true,
				'auto_increment' => true
			),
			'tk_user_id' => array(
				'type' => 'TEXT',
				'null' => true,
			),
			'tk_user_type' => array(
				'type' => 'TEXT',
				'null' => true,
			),
			'tk_app_type' => array(
				'type' => 'TEXT',
				'null' => true,
			),
			'token' => array(
				'type' => 'TEXT',
				'null' => true,
			)

		));
		$forge->addKey('token_id', true);
		$forge->createTable('token_tbl', true);



		$forge->addField(array(
			'conv_id' => array(
				'type' => 'INT',
				'constraint' => 5,
				'unsigned' => true,
				'auto_increment' => true
			),
			'conv_user1' => array(
				'type' => 'TEXT',
				'null' => true,
			),
			'conv_user2' => array(
				'type' => 'TEXT',
				'null' => true,
			),
			'conv_last_msg' => array(
				'type' => 'TEXT',
				'null' => true,
			),
			'conv_last_msg_datetime' => array(
				'type' => 'TEXT',
				'null' => true,
			),
			'conv_last_msg_by' => array(
				'type' => 'TEXT',
				'null' => true,
			),
			'conv_type' => array(
				'type' => 'TEXT',
				'null' => true,
			),
			'conv_cre_datetime' => array(
				'type' => 'TEXT',
				'null' => true,
			),
			'timestamp' => array(
				'type' => 'INT',
				'null' => true,
			),

		));
		$forge->addKey('conv_id', TRUE);
		$forge->createTable('conv_tbl');

		$forge->addField(array(
			'msg_id' => array(
				'type' => 'INT',
				'constraint' => 5,
				'unsigned' => true,
				'auto_increment' => true
			),
			'msg_conv' => array(
				'type' => 'TEXT',
				'null' => true,
			),
			'msg_user' => array(
				'type' => 'TEXT',
				'null' => true,
			),
			'msg_user1' => array(
				'type' => 'TEXT',
				'null' => true,
			),
			'msg_txt' => array(
				'type' => 'TEXT',
				'null' => true,
			),
			'msg_type' => array(
				'type' => 'TEXT',
				'null' => true,
			),
			'msg_file' => array(
				'type' => 'TEXT',
				'null' => true,
			),
			'msg_status' => array(
				'type' => 'TEXT',
				'null' => true,
			),
			'msg_datetime' => array(
				'type' => 'TEXT',
				'null' => true,
			)

		));
		$forge->addKey('msg_id', TRUE);
		$forge->createTable('msg_tbl');
	}
}
