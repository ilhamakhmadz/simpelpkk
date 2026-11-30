<?php
defined('BASEPATH') or exit('No direct script access allowed');

/**
 * Base Model
 *
 * @package CI-Beam
 * @category Model
 * @author Ardi Soebrata
 *
 * @property CI_DB_active_record $db
 * @property CI_DB_forge $dbforge
 * @property CI_Input $input
 * @property Datatables $datatables
 *
 */
class MY_Model extends CI_Model
{
    protected $table;
    protected $id_field = 'id';
    protected $filter_fields = array();
    protected $is_filter_prep = false;
    protected $is_sorter_prep = false;

    /**
     * Insert data to table
     *
     * @param array $data
     * @return boolean
     */
    public function insert($data)
    {
        unset($data[$this->id_field]);
        return $this->db->insert($this->table, $data);
    }

    /**
     * Update data to table
     *
     * @param mixed $id
     * @param array $data
     * @return boolean
     */
    public function update($id, $data)
    {
        unset($data[$this->id_field]);
        return $this->db->update($this->table, $data, array($this->id_field => $id));
    }

    /**
     * Delete data from table
     *
     * @param mixed $id
     * @return boolean
     */
    public function delete($id)
    {
        return $this->db->delete($this->table, array($this->id_field => $id));
    }

    public function prep_query()
    {
    }
    
    /**
     * Get data by id
     *
     * @param mixed $id
     * @return object/boolean
     */
    public function get_by_id($id)
    {
        $query = $this->db->get_where($this->table, array($this->table . '.' . $this->id_field => $id));
        if ($query->num_rows() > 0) {
            return $query->row();
        } else {
            return false;
        }
    }

    /**
     * Get list of data from table
     * Automatically create Pagination Class if base_url is not empty.
     *
     * @return array
     */
    public function get_list($base_url = '', $offset = 0, $limit = 0)
    {
        // If base_url is empty, list all data.
        if (empty($base_url)) {
            return $this->db->get($this->table)->result();
        } else {
            $this->load->library('pagination');

            // Set pagination limit
            if (empty($limit)) {
                if ($this->input->get('page_limit')) {
                    $limit = (int) $this->input->get('page_limit');
                } else {
                    $limit = $this->config->item('rows_limit');
                }
            }

            // Set pagination offset
            if (empty($offset)) {
                $offset = $this->uri->segment(4);
                if ($offset > 0) {
                    $offset = ($offset - 1) * $limit;
                }
            }

            // Set base_url,
            $last_char = substr($base_url, -1, 1);
            if ($last_char == '/') {
                $base_url .= '?';
            } elseif ($last_char != '?') {
                $base_url .= '/?';
            }

            // Get number of rows
            $row_counts = $this->db->count_all_results($this->table);

            // Create pagination
            $config['base_url'] = $base_url;
            $config['total_rows'] = $row_counts;
            $config['per_page'] = $limit;
            $this->pagination->initialize($config);

            // Execute query
            $query = $this->db->get($this->table, $limit, $offset);
            return $query->result();
        }
    }

    /**
     * Get all filter fields.
     * @return array();
     */
    public function get_filter_fields()
    {
        return $this->filter_fields;
    }

    /**
     * Set all filter fields.
     * @param array Array of field names.
     */
    public function set_filter_fields($fields)
    {
        $this->filter_fields = $fields;
    }

    /**
     * Add a filter field to filter fields list.
     * @param array Field name to add.
     */
    public function add_filter_field($filter)
    {
        if (!is_array($filter)) {
            return false;
        }
        $this->filter_fields = array_merge($this->filter_fields, $filter);
    }

    /**
     * Remove a field name from filter fields.
     * @param string Field name to remove.
     */
    public function remove_fitler_field($field_name)
    {
        $key = array_search($field_name, $this->filter_fields);
        if ($key) {
            unset($this->filter_fields[$key]);
        }
    }

    /**
     * Prepare sql for filters, by getting the filter list from GET or using $filters param if specified.
     *
     * @param string Array of filter fields and it's values.
     */
    public function prep_filters($filters = array())
    {
        // Don't prep if filter is already prepared.
        if ($this->is_filter_prep) {
            return;
        }

        // If $filters param is not specified, use input GET.
        if (!is_array($filters) || count($filters) == 0) {
            foreach ($this->filter_fields as $field => $operator) {
                $value = $this->input->get($field);
                if ($value) {
                    $filters[$field] = $value;
                }
            }
        }

        // Add filter to db.
        foreach ($this->filter_fields as $field => $operator) {
            if (isset($filters[$field])) {
                if ($operator == 'LIKE') {
                    $this->db->like($field, $filters[$field]);
                } else {
                    $this->db->where($field, $filters[$field]);
                }
            }
        }

        // Set filter prep flag, so that no redundant filter callings.
        $this->is_filter_prep = true;
    }

    /**
     * Get status of filter prep.
     *
     * @return boolean TRUE if filter is prepared, FALSE if filter is not prepared.
     */
    public function is_filter_prep()
    {
        return $this->is_filter_prep;
    }

    /**
     * Get row count.
     *
     * Please set additional where and grouping statements before calling this function.
     *
     * @param array $filters Array of filters.
     * @return int Number of row.
     */
    public function get_row_count($filters = array(), $table_name = null)
    {
        $this->prep_filters($filters);

        if (is_string($table_name)) {
            $this->db->from($table_name);
        } else {
            $this->db->from($this->table_name);
        }

        return $this->db->count_all_results();
    }

    /**
     * Prepare sql for sorter, by getting the sorter from GET or using $sort_string param if GET is not specified.
     *
     * @param string SQL order statement.
     */
    public function prep_sorters($sort_string = '')
    {
        // Don't prep if sorter is already prepared.
        if ($this->is_sorter_prep) {
            return;
        }

        $sort_by = $this->input->get($this->config->item('sort_by_query_string'));
        $sort_order = $this->input->get($this->config->item('sort_order_query_string'));

        // If input GET is not specified, use $sort_string param.
        if ($sort_by) {
            if (!$sort_order) {
                $sort_order = 'asc';
            }
            $this->db->order_by($sort_by, $sort_order);

            // Set sorter prep flag, so that no redundant sorter callings.
            $this->is_sorter_prep = true;
        } else {
            $this->db->order_by($sort_string);

            // Set sorter prep flag, so that no redundant sorter callings.
            $this->is_sorter_prep = true;
        }
    }

    /**
     * Get status of sorter prep.
     *
     * @return boolean TRUE if sorter is prepared, FALSE if sorter is not prepared.
     */
    public function is_sorter_prep()
    {
        return $this->is_sorter_prep;
    }

    /**
     * Generate options from data tree
     *
     * @param array $tree
     * @param string $sep
     * @return array
     */
    public function generate_options($tree, $sep = '')
    {
        $result = array();
        foreach ($tree as $node) {
            $result[$node['id']] = $sep . $node['name'];
            if (isset($node['children'])) {
                $result = $result + $this->generate_options($node['children'], $sep . '&nbsp;&nbsp;');
            }
        }
        return $result;
    }
    
    /**
     * Get data by id
     *
     * @param mixed $id
     * @return object/boolean
     */
    public function get_all($limit = 0, $offset = 0)
    {
        $this->prep_query();
        
        if (isset($this->default_sort_field) && $this->default_sort_field != "") {
            $sort = $this->default_sort_order;
            if ($this->default_sort_order == "") {
                $sort = "ASC";
            }
            $this->db->order_by($this->default_sort_field, $sort);
        }
        
        if ($limit != 0) {
            $query = $this->db->get($this->table, $limit, $offset);
        } else {
            $query = $this->db->get($this->table);
        }
        
        if ($query->num_rows() > 0) {
            return $query->result();
        } else {
            return false;
        }
    }

    /**
     * Count all visible rows in the model table.
     *
     * @return int
     */
    public function count_all()
    {
        $this->db->from($this->table);
        $this->db->where('visible', 1);
        return $this->db->count_all_results();
    }

    /**
     * Count visible rows filtered by an assoc array of column => value.
     * Used for region-scoped dashboard counts.
     *
     * @param array $where
     * @return int
     */
    public function count_filtered($where = array())
    {
        $this->db->from($this->table);
        $this->db->where('visible', 1);
        foreach ($where as $col => $val) {
            if ($val !== '' && $val !== null) {
                $this->db->where($col, $val);
            }
        }
        return $this->db->count_all_results();
    }

    public function get_dropdown_array($display_field, $id_field = '')
    {
        if (empty($id_field)) {
            $id_field = $this->id_field;
        }

        $rows = $this->get_all();
        $result = array('' => '(Pilih)');

        if ($rows) {
            foreach ($rows as $row) {
                $result[$row->{$id_field}] = $row->{$display_field};
            }
        }
        return $result;
    }
}
