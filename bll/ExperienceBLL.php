<?php
class ExperienceBLL {
    private ExperienceDAL $dal;
    public function __construct(ExperienceDAL $dal) { $this->dal = $dal; }

    public function submitExperience(array $data, ?array $files = null): array {
        if (trim((string)($data['website'] ?? '')) !== '') return ['success'=>true,'requires_approval'=>true];
        $required=['full_name','email','country','destination','trip_type','trip_date','rating','title','story'];
        foreach($required as $field) if(trim((string)($data[$field]??''))==='') return ['success'=>false,'error'=>'Please complete every required field.','field'=>$field];
        if(!filter_var($data['email'],FILTER_VALIDATE_EMAIL)) return ['success'=>false,'error'=>'Please enter a valid email address.','field'=>'email'];
        if(empty($data['consent_given'])||empty($data['privacy_consent'])) return ['success'=>false,'error'=>'Please accept both consent statements before submitting.'];
        $rating=(int)$data['rating']; if($rating<1||$rating>5)return ['success'=>false,'error'=>'Please choose a rating from 1 to 5.','field'=>'rating'];
        $limits=['full_name'=>120,'email'=>190,'phone'=>50,'country'=>120,'destination'=>180,'trip_type'=>80,'title'=>180,'highlight'=>300,'story'=>5000];
        foreach($limits as $field=>$max) if(mb_strlen(trim((string)($data[$field]??'')))>$max)return ['success'=>false,'error'=>ucfirst(str_replace('_',' ',$field))." is too long (maximum $max characters).",'field'=>$field];
        $tripDate=trim((string)($data['trip_date']??''));
        if($tripDate!==''&&(!DateTime::createFromFormat('Y-m-d',$tripDate)||$tripDate>date('Y-m-d')))return ['success'=>false,'error'=>'Please enter a valid trip date that is not in the future.','field'=>'trip_date'];
        $email=strtolower(trim((string)$data['email']));$title=trim(strip_tags((string)$data['title']));
        if($this->dal->hasRecentDuplicate($email,$title,15))return ['success'=>false,'error'=>'This experience was already submitted recently. Please wait before trying again.'];

        $photoPaths=[];
        if($files&&isset($files['error'])){
            $errors=is_array($files['error'])?$files['error']:[$files['error']];
            if(count(array_filter($errors,static fn($error)=>(int)$error!==UPLOAD_ERR_NO_FILE))>0){
                require_once __DIR__.'/../services/FileUploadService.php';
                $upload=(new FileUploadService())->uploadPublicImages($files,'experiences',5);
                if(empty($upload['success']))return ['success'=>false,'error'=>$upload['error']??'The photos could not be uploaded.'];
                $photoPaths=$upload['paths']??[];
            }
        }
        $alts=array_values(array_map(static fn($value)=>mb_substr(trim(strip_tags((string)$value)),0,180),(array)($data['photo_alt']??[])));
        $cover=max(0,min(count($photoPaths)-1,(int)($data['cover_index']??0)));
        $photos=[];foreach($photoPaths as $index=>$path)$photos[]=['path'=>$path,'alt_text'=>$alts[$index]??($title.' — '.trim((string)$data['destination'])),'is_cover'=>$index===$cover];
        if($photos&&$cover>0){$chosen=$photos[$cover];array_splice($photos,$cover,1);array_unshift($photos,$chosen);}
        $slug=$this->slug($title).'-'.substr(bin2hex(random_bytes(3)),0,6);
        $payload=[
            'slug'=>$slug,'full_name'=>trim(strip_tags((string)$data['full_name'])),'email'=>$email,'phone'=>trim(strip_tags((string)($data['phone']??''))),
            'country'=>trim(strip_tags((string)$data['country'])),'destination'=>trim(strip_tags((string)$data['destination'])),'trip_date'=>$tripDate,
            'rating'=>$rating,'title'=>$title,'story'=>trim(strip_tags((string)$data['story'])),'highlight'=>trim(strip_tags((string)($data['highlight']??''))),
            'trip_type'=>trim(strip_tags((string)$data['trip_type'])),'photo_path'=>$photos[0]['path']??null,'status'=>'PENDING','is_featured'=>0,
            'consent_given'=>1,'privacy_consent'=>1,'ip_hash'=>$data['_ip_hash']??null,
        ];
        try{$id=$this->dal->createExperienceWithPhotos($payload,$photos);return ['success'=>true,'requires_approval'=>true,'id'=>$id];}
        catch(Throwable $error){$this->removeUploads($photoPaths);error_log('Experience submission failed: '.$error->getMessage());return ['success'=>false,'error'=>'Your experience could not be submitted right now. Please try again.'];}
    }

    private function slug(string $value):string{$value=iconv('UTF-8','ASCII//TRANSLIT//IGNORE',$value)?:$value;$value=strtolower((string)preg_replace('/[^a-zA-Z0-9]+/','-',$value));return trim($value,'-')?:'traveler-story';}
    private function removeUploads(array $paths):void{foreach($paths as $path){if(str_starts_with($path,'assets/uploads/experiences/')){$file=dirname(__DIR__).'/'.$path;if(is_file($file))@unlink($file);}}}
    public function getExperiences(int $limit=18,int $offset=0):array{return $this->dal->getExperiences($limit,$offset);}
    public function searchExperiences(array $filters,int $limit,int $offset):array{return $this->dal->searchApprovedExperiences($filters,$limit,$offset);}
    public function countExperiences(array $filters=[]):int{return $this->dal->countApprovedExperiences($filters);}
    public function getApprovedExperiencesCount():int{return $this->dal->getApprovedExperiencesCount();}
    public function getFeaturedExperiences(int $limit = 5): array { return $this->dal->getFeaturedExperiences($limit); }
    public function getApprovedExperiences(int $limit = 18, int $offset = 0): array { return $this->dal->getApprovedExperiences($limit, $offset); }
    public function getPublicStats():array{return $this->dal->getPublicStats();}
    public function getFilterOptions():array{return $this->dal->getPublicFilterOptions();}
}
