<?php

class Model_bkk extends CI_Model
{
    public function count($table)
    {
        return $this->db->count_all_results($table);
    }    

    public function count_one($table, $col, $val)
    {
        return $this->db->where($col, $val)->count_all_results($table);
    }

    public function count_two($table, $col1, $val1, $col2, $val2)
    {
        return $this->db->where($col1, $val1)->where($col2, $val2)->count_all_results($table);
    }

    public function count_two_like($table, $col1, $val1, $col2, $val2)
    {
        return $this->db->where($col1, $val1)->like($col2, $val2)->count_all_results($table);
    }

    public function count_three($table, $col1, $val1, $col2, $val2, $col3, $val3)
    {
        return $this->db->where($col1, $val1)->where($col2, $val2)->where($col3, $val3)->count_all_results($table);
    }

    public function count_three_like($table, $col1, $val1, $col2, $val2, $col3, $val3)
    {
        return $this->db->where($col1, $val1)->like($col2, $val2)->like($col3, $val3)->count_all_results($table);
    }

    public function select($table)
    {
        return $this->db->get($table)->result();
    }

    public function get($table, $id)
    {
        return $this->db->get_where($table, $id)->result();
    }

    public function get_limit($table, $id, $where, $order, $cending, $limit)
    {
        $this->db->from($table);
        $this->db->where($id, $where);
        $this->db->order_by($order, $cending);
        $this->db->limit($limit);
        $query = $this->db->get();
        return $query->result();
    }

    public function get_one($table, $id, $idwhere)
    {
        $result = $this->db->where($idwhere, $id)
            ->limit(1)
            ->get($table);
        if ($result->num_rows() > 0) {
            return $result->row();
        } else {
            return array();
        }
    }

    public function get_one_ordered($table, $where, $cending)
    {
        $result = $this->db->order_by($where, $cending)
            ->get($table);
        if ($result->num_rows() > 0) {
            return $result->row();
        } else {
            return array();
        }
    }

    public function get_one_multi_params($table, $id1, $idwhere1, $id2, $idwhere2)
    {
        $result = $this->db->where($idwhere1, $id1)
            ->where($idwhere2, $id2)
            ->limit(1)
            ->get($table);
        if ($result->num_rows() > 0) {
            return $result->row();
        } else {
            return array();
        }
    }

    public function get_whr($table, $id, $where, $order, $cending, $limit = null, $start = null)
    {
        $this->db->from($table);
        $this->db->where($id, $where);
        $this->db->order_by($order, $cending);
        $this->db->limit($limit, $start);
        $query = $this->db->get();
        return $query->result();
    }

    public function insert($table, $data)
    {
        $this->db->insert($table, $data);
    }

    public function update($table, $data, $id)
    {
        $this->db->where($id);
        $this->db->update($table, $data);
    }

    public function delete($table, $id)
    {
        $this->db->where($id);
        $this->db->delete($table);
    }    

    public function search($table, $col, $keyword, $order, $cending, $limit = null, $start = null)
    {
        $this->db->select('*');
        $this->db->from($table);
        $this->db->like($col, $keyword);
        $this->db->order_by($order, $cending);
        $this->db->limit($limit, $start);
        return $this->db->get()->result();
    }

    public function multi_search($table, $where, $val, $col1, $keyword1, $col2, $keyword2, $order, $cending, $limit = null, $start = null)
    {
        $this->db->select('*');
        $this->db->from($table);
        $this->db->where($where, $val);
        $this->db->like($col1, $keyword1);
        $this->db->like($col2, $keyword2);
        $this->db->order_by($order, $cending);
        $this->db->limit($limit, $start);
        return $this->db->get()->result();
    }

    public function single_search($table, $where, $val, $col, $keyword, $order, $cending, $limit = null, $start = null)
    {
        $this->db->select('*');
        $this->db->from($table);
        $this->db->where($where, $val);
        $this->db->like($col, $keyword);
        $this->db->order_by($order, $cending);
        $this->db->limit($limit, $start);
        return $this->db->get()->result();
    }

    function check_value($table, $column, $val)
    {
        $this->db->where($column, $val);
        $query = $this->db->get($table);
        if ($query->num_rows() > 0) {
            return true;
        } else {
            return false;
        }
    }
}
