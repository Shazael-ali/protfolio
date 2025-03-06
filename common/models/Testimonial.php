<?php

namespace common\models;

use Exception;
use Throwable;
use Yii;
use yii\web\UploadedFile;
use yii\imagine\Image;

/**
 * This is the model class for table "testimonial".
 *
 * @property int $id
 * @property int $project_id
 * @property int $customer_image_id
 * @property string $title
 * @property string $customer_name
 * @property string $review
 * @property int $rating
 *
 * @property File $customerImage
 * @property Project $project
 */
class Testimonial extends \yii\db\ActiveRecord
{

    /**
     * {@inheritdoc}
     */
    public $imageFile;
    public static function tableName()
    {
        return 'testimonial';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['project_id', 'title', 'customer_name', 'review', 'rating'], 'required'],
            [['project_id', 'customer_image_id', 'rating'], 'integer'],
            [['review'], 'string'],
            [['title', 'customer_name'], 'string', 'max' => 255],
            // [['customer_image_id'], 'exist', 'skipOnError' => true, 'targetClass' => File::class, 'targetAttribute' => ['customer_image_id' => 'id']],
            [['project_id'], 'exist', 'skipOnError' => true, 'targetClass' => Project::class, 'targetAttribute' => ['project_id' => 'id']],
            [['imageFile'],'file','skipOnEmpty' => true ,'extensions'=> 'png,jpeg,jpg'],
            ['rating','integer','min'=>0, 'max'=>5]
        ];
    }

    /**
     * {@inheritdoc}
     */


    public function attributeLabels()
    {
        return [
            'id' => Yii::t('app', 'ID'),
            'project_id' => Yii::t('app', 'Project ID'),
            'customer_image_id' => Yii::t('app', 'Customer Image ID'),
            'title' => Yii::t('app', 'Title'),
            'customer_name' => Yii::t('app', 'Customer Name'),
            'rating' => Yii::t('app', 'Rating'),
            'imageFile' => Yii::t('app','Image')
        ];
    }

    /**
     * Gets query for [[CustomerImage]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getCustomerImage()
    {
        return $this->hasOne(File::class, ['id' => 'customer_image_id']);
    }

    /**
     * Gets query for [[Project]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getProject()
    {
        return $this->hasOne(Project::class, ['id' => 'project_id']);
    }

    public function uploadImageFile(){
       $this->imageFile = UploadedFile::getInstance($this,'imageFile');
    }
    public function saveImage() {
        if($this->imageFile){

            $db = Yii::$app->db;
            $transaction = $db->beginTransaction();

            try {
                $file = new file;
                $file->name = \uniqid(true) . '.' . $this->imageFile->extension;
                $file->path_url = Yii::$app->params['uploads']['testmonials'];
                $file->base_url = Yii::$app->urlManager->createAbsoluteUrl($file->path_url);
                $file->mime_type = \mime_content_type($this->imageFile->tempName);
                $file->save();

                $this->customer_image_id = $file->id;

                $thumbnail = Image::thumbnail($this->imageFile->tempName, null, 1000);
                if (!$thumbnail->save($file->path_url . '/' . $file->name)) {
                    $this->addError('imageFile', Yii::t('app', 'Failed to save image'));
                    return false;
                }
                $transaction->commit();
            } catch (\Exception $e) {
                $transaction->rollBack();
                $this->addError('imageFile', Yii::t('app', 'Failed to save image') . '[' . $e->getMessage() . ']');
                return false;
            } catch (\Throwable $e) {
                $transaction->rollBack();
                $this->addError('imageFile', Yii::t('app', 'Failed to save image') . '[' . $e->getMessage() . ']');
                return false;
            }

        }
        return true;
    }

    public function imageAbsoulteUrl() {

       return $this->customerImage ? $this->customerImage->absoluteUrl() :[];
    }

    public function imageConfig() {
      return $this->customerImage ?  [['key'=>$this->customerImage->id]] : [];
    }

    // public function afterDelete()
    // {
    //     $db = Yii::$app->db;
    //     $transaction = $db->beginTransaction();

    //     try{
    //         parent::afterDeleteInternal();
    //         $this->customerImage->deleteInternal();
    //         var_dump($this->customerImage->deleteInternal());
    //         exit;
    //         $transaction->commit();
    //         return true;
    //     }
    //     catch(Exception $e){
    //        $transaction->rollBack();
    //          Yii::$app->session->setFlash('danger','faild to delete image');
    //         return false;
    //     } catch (Throwable $e) {
    //          $transaction->rollBack();
    //         Yii::$app->session->setFlash('danger', 'faild to delete image');
    //         return false;

    //     }

    // }

    public function afterDelete()
    {
        parent::afterDelete(); // Call parent's afterDelete()

        // Ensure the customerImage relationship exists
        if ($this->customerImage) {
            try {
                // Delete the associated customerImage
                if ($this->customerImage->delete() === false) {
                    throw new Exception('Failed to delete customerImage.');
                }

                // Optionally, unlink the associated image file
                $imagePath = $this->customerImage->path_url . '/' .  $this->customerImage->name;
                if (file_exists($imagePath)) {
                    unlink($imagePath);
                }

                Yii::$app->session->setFlash('success', 'Record and associated image deleted successfully.');
                return true;
            } catch (Exception $e) {
                Yii::error('Error deleting customerImage: ' . $e->getMessage(), __METHOD__);
                Yii::$app->session->setFlash('danger', 'Failed to delete image: ' . $e->getMessage());
                return false;
            } catch (Throwable $e) {
                Yii::error('Error deleting customerImage: ' . $e->getMessage(), __METHOD__);
                Yii::$app->session->setFlash('danger', 'Failed to delete image: ' . $e->getMessage());
                return false;
            }
        }

        return true;
    }
}
