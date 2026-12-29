<?php
/*
 Template Name: Ajax Update Page
 */
wp_reset_postdata(); 
if(isset($_POST['location_name']) && !empty($_POST['location_name'])){
	$location_name = $_POST['location_name'];
	$args = array( 'post_type' => 'job', 'post_status' => 'publish','meta_key'=> 'location','meta_value'=> $location_name);
	$myposts = get_posts( $args );
	$returnable_data = "<option value=''>All Department</option>";
	if(!empty($myposts) && count($myposts) != 0){
		$departments = array();
		foreach ( $myposts as $post ) : setup_postdata( $post ); 
			if (!in_array(get_field('department'), $departments)){
				array_push($departments,get_field('department'));
				$Department = get_field('department');
				$returnable_data.= "<option value='".$Department."'>".$Department."</option>";
			  }
		endforeach; 
	}
		echo $returnable_data;exit;
}
if(isset($_POST['department_list']) && !empty($_POST['department_list'])){
	$args = array( 'post_type' => 'job', 'post_status' => 'publish', 'posts_per_page' => -1);
	$myposts = get_posts( $args );
	$returnable_department = "<option value=''>All Department</option>";
	if(!empty($myposts) && count($myposts) != 0){
		$all_departments = array();
		foreach ( $myposts as $post ) : setup_postdata( $post ); 
			if (!in_array(get_field('department'), $all_departments)){
				array_push($all_departments,get_field('department'));
				$Department = get_field('department');
				$returnable_department.= "<option value='".$Department."'>".$Department."</option>";
			  }
		endforeach; 
	}
		echo $returnable_department;exit;
}
?>
