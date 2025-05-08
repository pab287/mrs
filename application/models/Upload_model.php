<?php defined('BASEPATH') OR exit('No direct script access allowed');
class Upload_model extends CI_Model{
	function __construct(){
		parent::__construct();
	}
	
	function uploadFile($config=array()){
		$resultset = array();
		$files = (isset($_FILES["files"]) && $_FILES["files"])? $_FILES["files"]: false;
		if($config){
			$createThumbnail = false;
			$uploadPath = realpath(".uploads/files/images");

			if(isset($config["create_thumbnail"]) && $config["create_thumbnail"] == true){
				unset($config["create_thumbnail"]);
				$uploadPath = $config["upload_path"];
				$createThumbnail = true;
			}

			$this->upload->initialize($config);
			
			if($files){
				if (count($_FILES) > 1) {
					foreach($_FILES as $key => $image) {
						$_FILES['files']['name'] = $files['name'][$key];
						$_FILES['files']['type'] = $files['type'][$key];
						$_FILES['files']['tmp_name'] = $files['tmp_name'][$key];
						$_FILES['files']['error'] = $files['error'][$key];
						$_FILES['files']['size'] = $files['size'][$key];
					}
				}

				/** Original source code that has a error in count() */
				// if(count($files['name']) > 1){
				// 	foreach($files["name"] as $key => $image){
				// 		$_FILES["files"]["name"] = $files["name"][$key];
				// 		$_FILES["files"]["type"] = $files["type"][$key];
				// 		$_FILES["files"]["tmp_name"] = $files["tmp_name"][$key];
				// 		$_FILES["files"]["error"] = $files["error"][$key];
				// 		$_FILES["files"]["size"] = $files["size"][$key];
				// 	}
				// }
				
				if (!$this->upload->do_upload('files')){
						$error = array('error' => $this->upload->display_errors());
						$resultset["response"] = false;
						$resultset["data"] = $error;
						$resultset["message"] = $this->upload->display_errors();
				}else{
					$data = $this->upload->data();
					if($data){
						if($createThumbnail == true){
							$tempFileName = $data["file_name"];
							$created = $this->createThumbnailPathFolder($uploadPath);
							if($created){
								$this->resizeImage($tempFileName, $uploadPath);
							}
						}

						$resultset["response"] = true;
						$resultset["files"][] = $data;
						$resultset["message"] = "upload file successful.";
					}else{
						$resultset["response"] = false;
						$resultset["message"] = "no data to upload!";
					}
				}
			}else{
				$resultset["response"] = false;				
				$resultset["message"] = "no file to upload!";
			}
		}else{
			$resultset["response"] = false;
			$$resultset["message"] = "upload configuration was not set!";
		}
		
		return $resultset;
	}

	public function createThumbnailPathFolder($currentPath=null){
		if($currentPath){
			$createFilePath = false;
			$thumbnailPath = rtrim($currentPath, '/')."/thumbnails";

			if (!file_exists($thumbnailPath)) {
                $mkdir = mkdir($thumbnailPath, 0777, true);
                if ($mkdir){ $createFilePath = true; }
			}else{ $createFilePath = true; }
			
			if($createFilePath){ return true; }
			else{ return false; }
		}else{ return false; }
	}

	public function resizeImage($filename=null, $filepath=null){
		$source_path = rtrim($filepath, '/')."/".$filename;
		$target_path = rtrim($filepath, '/')."/thumbnails";

		$config_manip = array(
			'image_library' => 'gd2',
			'source_image' => $source_path,
			'new_image' => $target_path,
			'maintain_ratio' => TRUE,
			'create_thumb' => TRUE,
			'thumb_marker' => '',
			'width' => 75,
			'height' => 75
		);
  
		$this->load->library('image_lib', $config_manip);
		if (!$this->image_lib->resize()) { return false; }
		else{ return true; }
		$this->image_lib->clear();
	 }
	 
	 public function checkImagePath($image=null, $filepath=null){
		 if($image){
			 $filePath = realpath($filepath);
			 $file = $filePath."/".$image;
			 
			 if(file_exists($file)){ return true; }
			 else{ return false; }
		 }else{ return false; }
	 }
	 
	 public function checkImageThumbnailPath($image=null, $filepath=null){
		 if($image){
			 $filePath = realpath($filepath);
			 $file = $filePath."/".$image;
			 
			 if(file_exists($file)){ return true; }
			 else{ return false; }
		 }else{ return false; }
	 }

	 public function moveUploadedFile($file=null, $fromFolder=null, $destinationFolder=null, $createThumb=false){
        if($file && $fromFolder && $destinationFolder){
            $session = $this->core_layout->getCurrentSession();

            $imagesPath = $fromFolder."/".$file;
            if (file_exists($imagesPath)) {
                $createFilePath = false;

                if (!file_exists($destinationFolder)) {
                    $mkdir = mkdir($destinationFolder, 0777, true);
                    if ($mkdir){ $createFilePath = true; }
                }else{ $createFilePath = true; }

                if($createFilePath == false){
                    return false;
                }else{
                    $newFolder = $destinationFolder."/".$file;
					rename($imagesPath, $newFolder);
					
					if($createThumb){
						$created = $this->createThumbnailPathFolder($destinationFolder);
						if($created){
							$this->resizeImage($file, $destinationFolder);
						}
					}
                    return true;
                }
            }else{
                return false;
            }
        }else{
            return false;
        }
    }
}