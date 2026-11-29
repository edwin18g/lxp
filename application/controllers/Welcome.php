<?php defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Welcome Controller
 *
 * This class handles welcome module functionality
 *
 * @package     classiebit
 * @author      prodpk
 */

class Welcome extends Public_Controller
{

    /**
     * Constructor
     */
    function __construct()
    {
        parent::__construct();

        $this->load->model(array(
            'admin/gallaries_model',
            'admin/testimonials_model',
            'admin/blogs_model',
            'admin/sliders_model',
            'course_model',
            'event_model',
            'users_model',
        ));
    }

    private function get_featured_c_e()
    {
        $f_courses = $this->course_model->get_f_courses();
        if (empty($f_courses)) {
            $f_courses = $this->course_model->get_courses();
        }
        $data['f_courses'] = $f_courses;
        $data['f_events'] = $this->event_model->get_f_events();

        $tutor_ids = array();
        foreach ($this->ion_auth->get_users_by_group(2)->result() as $val)
            $tutor_ids[] = $val->user_id;

        $data['tutors'] = $this->course_model->get_tutors($tutor_ids);

        foreach ($data['f_courses'] as $key => $val)
            if ($val->users_id)
                foreach ($data['tutors'] as $v)
                    if ($v->id === $val->users_id)
                        $val->tutor = $v;

        return $data;
    }


    function sample_json()
    {


        echo "Dsd";

        die;
    }
    /**
     * Default
     */
    function index()
    {
        // echo "<pre>"; print_r($_SESSION);die;
        /* Initialize assets and title */
        $this
            ->add_plugin_theme(array(
                "owl-carousel/owl.carousel.css",
                "owl-carousel/owl.carousel.min.js",
                "theme-lib/counter.js",
                "theme-lib/isotope.pkgd.min.js",
                "theme-lib/jquery.mb.YTPlayer.min.js",
                // "theme-lib/jquery.stellar.min.js",
                'easy-autocomplete/easy-autocomplete.min.css',
                'easy-autocomplete/easy-autocomplete.themes.min.css',
                'easy-autocomplete/jquery.easy-autocomplete.min.js',
            ), 'default')
            ->add_js_theme("pages/welcome/index_i18n.js", TRUE);

        // setup page header data
        $this->set_title(sprintf(lang('welcome title'), $this->settings->site_name));

        $data = $this->includes;

        $c_e_data = $this->get_featured_c_e();


        $course_access_list = array();
        if (isset($_SESSION['user_id'])) {

            $user_id = $_SESSION['user_id'];
            $course_access_list = $this->course_model->get_my_courses_ids($user_id);

            if (!empty($course_access_list)) {
                $course_access_list = array_column($course_access_list, 'cs_course_id');
            }
        }

        $testimonials = $this->testimonials_model->get_testimonials(TRUE);
        if (empty($testimonials)) {
            $testimonials = array(
                (object) array(
                    'id' => 1,
                    't_name' => 'Anand Kumar',
                    't_type' => 'BigData Engineer',
                    't_feedback' => 'The hands-on Spark and Kafka projects transformed my understanding. I went from beginner to leading analytics pipelines within 3 months!',
                    'image' => ''
                ),
                (object) array(
                    'id' => 2,
                    't_name' => 'Priya Sharma',
                    't_type' => 'Data Analyst',
                    't_feedback' => 'Incredible course structure and batch support. Real-time doubt resolution helped me clear technical interviews easily.',
                    'image' => ''
                ),
                (object) array(
                    'id' => 3,
                    't_name' => 'Rajesh V.',
                    't_type' => 'Senior ETL Developer',
                    't_feedback' => 'The best investment for big data learning. Highly recommended for anyone wanting practical experience over theoretical slides.',
                    'image' => ''
                )
            );
        }

        // set content data
        $content_data = array(
            'gallaries' => $this->gallaries_model->get_gallaries(6),
            'testimonials' => $testimonials,
            'f_courses' => $c_e_data['f_courses'],
            'f_events' => $c_e_data['f_events'],
            'tutors' => $c_e_data['tutors'],
            'count_courses' => $this->course_model->count_courses(),
            'count_batches' => $this->course_model->count_batches(),
            'count_events' => $this->event_model->count_events(),
            'count_tutors' => $this->users_model->count_users(),
            'u_events' => $this->event_model->get_u_events(),
            'sliders' => $this->sliders_model->get_active_sliders(),
            'blogs' => $this->blogs_model->get_blogs(3),
            'my_courses' => $course_access_list
        );
        // load views
        $data['content'] = $this->load->view('welcome', $content_data, TRUE);
        $this->load->view($this->template, $data);
    }
    function secure_create($secure)
    {
        $param = array();
        $http_response = array();
        $param['id'] = $_SESSION['user_id'];
        $param['secure_device'] = '1';
        $param['secure_key'] = $secure;
        $this->users_model->enable_secure($param);
        $http_response['error'] = false;
        echo json_encode($http_response);
        die;
    }
}

/* Welcome controller ends */