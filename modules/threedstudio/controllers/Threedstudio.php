<?php

defined('BASEPATH') or exit('No direct script access allowed');
header('Content-Type: text/html; charset=utf-8');

class Threedstudio extends AdminController
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model(['threedstudio_model', 'staff_model', 'payment_modes_model', 'settings_model']);
    }

    /**
     * Display the list of 3D studios.
     *
     * @return void
     */
    public function index()
    {
        $data['title']    = _l('threedstudio_list');
        $data['records']  = $this->threedstudio_model->all();
        $data['staff']    = $this->staff_model->get('', ['active' => 1]);
        $data['projects'] = $this->threedstudio_model->get_projects();
        
        $this->load->view('index', $data);
    }

    /**
     * Save a new 3D studio.
     * Handles AJAX requests for creation.
     *
     * @return void
     */
    public function save_threedstudio()
    {


        if (!has_permission('threedstudio', get_staff_user_id(), 'create')) {
            access_denied('threedstudio');
        }

        if ($this->input->is_ajax_request()) {
            $data = $this->input->post();

            if(get_option('threedstudio_purchase_is_valid') != 1){
                echo json_encode([
                    'success' => false,
                    'message' => _l('Please verify your purchase item token before proceeding.')
                ]);
                return;
            }

            if (empty($data['name'])) {
                echo json_encode([
                    'success' => false,
                    'message' => _l('The title field is required')
                ]);
                return;
            }

            $data['date_created'] = $data['date_updated'] = date('Y-m-d H:i:s');
            $data['hash']         = app_generate_hash();
            $data['data']         = '';
            $data['created_by']   = get_staff_user_id();

            $insert_id = $this->threedstudio_model->add($data);

            echo json_encode([
                'success'   => (bool) $insert_id,
                'insert_id' => $insert_id,
                'message'   => $insert_id ? _l('created successfully') : _l('An error occurred while creating the threedstudio')
            ]);
        }
    }

    /**
     * View and update a specific 3D studio.
     *
     * @param int $id The ID of the 3D studio to view/update.
     * @return void
     */
    public function view($id)
    {
        if (!has_permission('threedstudio', get_staff_user_id(), 'view')) {
            access_denied('threedstudio');
        }

        $data['board']       = $this->threedstudio_model->get($id);
        $data['title']       = _l('threedstudio_list');
        $data['is_editable'] = has_permission('threedstudio', get_staff_user_id(), 'edit') ? 1 : 0;

        if ($this->input->post()) {
            if (!has_permission('threedstudio', get_staff_user_id(), 'edit')) {
                access_denied('threedstudio');
            }

            $post_data        = $this->input->post();
            $post_data['id']  = $id;

            $success = $this->threedstudio_model->update($post_data);

            set_alert($success ? 'success' : 'danger', $success ? _l('Sketchboard updated successfully') : _l('An error occurred while updating the threedstudio'));
            redirect(admin_url('threedstudio'));
        }

        if (!empty($data['board'])) {
            $this->load->view('edit', $data);
        } else {
            set_alert('danger', _l('Sketchboard not found'));
            redirect(admin_url('threedstudio'));
        }
    }

    /**
     * Update a 3D studio's JSON data file.
     *
     * @return void
     */
    public function update_threedstudio()
    {

        if (!has_permission('threedstudio', get_staff_user_id(), 'edit')) {
            access_denied('threedstudio');
        }

        $post_data = $_POST;
        $json_data = $post_data['json_data'];

        $fileName = 'threejs_' . $post_data['id'] . '.json';
        $filePath = module_dir_path('threedstudio', 'assets/models/') . $fileName;

        if (file_exists($filePath)) {
            unlink($filePath); // Delete existing file
        }

        if (file_put_contents($filePath, $json_data)) {
            set_alert('success', _l('updated successfully'));
        } else {
            set_alert('danger', _l('An error occurred while updating the threedstudio'));
        }

        redirect(admin_url('threedstudio'));
    }
    /**
     * Update a 3D studio's data.
     *
     * @return void
     */
    public function edit_threedstudio()
    {

       
        if(!has_permission('sketchboard', get_staff_user_id(), 'edit')){
            access_denied('sketchboard');
        }

        $post_data = $this->input->post();

        if (empty($post_data['name'])) {
            set_alert('danger', _l('The title field is required'));
            redirect(admin_url('threedstudio'));
        }
    
        $success = $this->threedstudio_model->update($post_data);
        
        if ($success > 0) {
            set_alert('success', _l('updated successfully'));
        } else {
            set_alert('danger', _l('An error occurred while updating'));
        }
        redirect(admin_url('threedstudio'));
    }

    /**
     * Delete a specific 3D studio and its JSON data file.
     *
     * @param int $id The ID of the 3D studio to delete.
     * @return void
     */
    public function delete($id)
    {
        if (!has_permission('threedstudio', get_staff_user_id(), 'delete')) {
            access_denied('threedstudio');
        }

        if (!is_numeric($id)) {
            set_alert('danger', _l('Invalid threedstudio ID'));
            redirect(admin_url('threedstudio'));
        }

        $fileName = 'threejs_' . $id . '.json';
        $filePath = module_dir_path('threedstudio', 'assets/models/') . $fileName;

        if (file_exists($filePath)) {
            unlink($filePath); // Delete existing file
        }

        $success = $this->threedstudio_model->delete($id);

        set_alert($success ? 'success' : 'danger', $success ? _l('deleted successfully') : _l('An error occurred while deleting the threedstudio'));
        redirect(admin_url('threedstudio'));
    }

    /**
     * Manage 3D studio settings including purchase code verification.
     *
     * @return void
     */
    public function setting()
    {
        if ($this->input->post()) {
            $post_data = $this->input->post();
            $purchase_code = $post_data['settings']['threedstudio_purchase_code'];

            if (threedstudio_verify($purchase_code,THREEDSTUDIO_MODULE_NAME_ITEM_ID)) {
                $post_data['settings']['threedstudio_purchase_is_valid'] = 1;
                $success = $this->settings_model->update($post_data);

                set_alert($success ? 'success' : 'danger', $success ? _l('settings_updated') : _l('An error occurred while updating settings'));
            } else {
                set_alert('danger', _l('Purchase code is invalid'));
            }

            redirect(admin_url('threedstudio/setting'));
        }

        $data['title'] = _l('threedstudio_setting');
        $this->load->view('manage', $data);
    }

    /**
     * Render the 3D studio data table.
     *
     * @return void
     */
    public function threedstudio_table()
    {
        if (!has_permission('threedstudio', '', 'view')) {
            access_denied('threedstudio');
        }

        $this->app->get_table_data(module_views_path('threedstudio', 'threedstudio_table'));
    }
}
