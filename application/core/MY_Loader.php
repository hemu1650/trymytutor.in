<?php 
class MY_Loader extends CI_Loader {
    public function template($template_name, $vars = array(), $return = FALSE)
    {
		
        $content  = $this->view('template/header', $vars, $return);
        $content .= $this->view($template_name, $vars, $return);
        $content .= $this->view('template/footer', $vars, $return);

        if ($return)
        {
            return $content;
        }
    }
    public function innerpage_template($template_name, $vars = array(), $return = FALSE)
    {
        
        $content  = $this->view('template/inner_header', $vars, $return);
        $content .= $this->view($template_name, $vars, $return);
        $content .= $this->view('template/footer', $vars, $return);

        if ($return)
        {
            return $content;
        }
    }
    public function profile_template($template_name, $vars = array(), $return = FALSE)
    {
        
        $content  = $this->view('template/profile_header', $vars, $return);
        $content .= $this->view($template_name, $vars, $return);
        $content .= $this->view('template/footer', $vars, $return);

        if ($return)
        {
            return $content;
        }
    }

    public function searchpage_template($template_name, $vars = array(), $return = FALSE)
    {
        
        $content  = $this->view('template/searchpage_header', $vars, $return);
        $content .= $this->view($template_name, $vars, $return);
        $content .= $this->view('template/footer', $vars, $return);

        if ($return)
        {
            return $content;
        }
    }
    public function inquirypage_template($template_name, $vars = array(), $return = FALSE)
    {
        
        $content  = $this->view('template/inquirypage_header', $vars, $return);
        $content .= $this->view($template_name, $vars, $return);
        $content .= $this->view('template/footer', $vars, $return);

        if ($return)
        {
            return $content;
        }
    }
    public function newdesign_homepage_template($template_name, $vars = array(), $return = FALSE){
        $content  = $this->view('template/new_design/header', $vars, $return);
        $content .= $this->view($template_name, $vars, $return);
        $content .= $this->view('template/new_design/footer', $vars, $return);

        if ($return)
        {
            return $content;
        }   
    }
    public function newdesign_searchpage_template($template_name, $vars = array(), $return = FALSE)
    {
        
        $content  = $this->view('template/new_design/searchpage_header', $vars, $return);
        $content .= $this->view($template_name, $vars, $return);
        $content .= $this->view('template/new_design/footer', $vars, $return);

        if ($return)
        {
            return $content;
        }
    }
}
?>