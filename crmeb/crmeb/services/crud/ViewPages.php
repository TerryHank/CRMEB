<?php
/**
 *  +----------------------------------------------------------------------
 *  | CRMEB [ CRMEB赋能开发者，助力企业发展 ]
 *  +----------------------------------------------------------------------
 *  | Copyright (c) 2016~2022 https://www.crmeb.com All rights reserved.
 *  +----------------------------------------------------------------------
 *  | Licensed CRMEB并不是自由软件，未经许可不能去掉CRMEB相关版权
 *  +----------------------------------------------------------------------
 *  | Author: CRMEB Team <admin@crmeb.com>
 *  +----------------------------------------------------------------------
 */

namespace crmeb\services\crud;

use think\App;
use think\helper\Str;

/**
 * Class ViewPages
 * @author 等风来
 * @email 136327134@qq.com
 * @date 2023/4/1
 * @package crmeb\services\crud
 */
class ViewPages extends Make
{

    /**
     * @var string
     */
    protected $name = 'pages';

    /**
     * @var string
     */
    protected $fileMime = 'vue';

    /**
     * ViewPages constructor.
     * @param App $app
     */
    public function __construct(App $app)
    {
        parent::__construct($app);
        $this->basePath = $this->adminTemplatePath;
    }

    /**
     * @return string
     * @author 等风来
     * @email 136327134@qq.com
     * @date 2023/4/4
     */
    protected function setBaseDir(): string
    {
        return 'pages' . DS . 'crud';
    }

    /**
     * @param string $name
     * @param string $path
     * @param array $options
     * @return ViewPages
     * @author 等风来
     * @email 136327134@qq.com
     * @date 2023/4/3
     */
    public function handle(string $name, array $options = [])
    {
        $field = $options['field'] ?? [];
        $route = $options['route'] ?? '';
        $modelName = $options['modelName'] ?? $name;
        $tableFields = $options['tableFields'] ?? [];
        $searchFields = $options['searchField'] ?? [];

        $contentVue = [];
        $contentSearchVue = [];
        foreach ($field as $item) {
            $fieldValue = $item['field'];
            if (isset($item['type'])) {

                if (in_array($item['type'], ['radio', 'select', 'checkbox', 'frameImages'])) {
                    $fieldValue = $fieldValue . $this->attrPrefix;
                }
                //组合表单展示数据
                switch ($item['type']) {
                    case 'frameImageOne':
                        $templateContent = file_get_contents($this->getStub('image'));
                        $contentVue[] = str_replace(['{%field%}', '{%name%}'], [$item['field'], $item['name']], $templateContent);
                        break;
                    case 'frameImages':
                        $templateContent = file_get_contents($this->getStub('images'));
                        $contentVue[] = str_replace(['{%field%}', '{%name%}'], [$fieldValue, $item['name']], $templateContent);
                        break;
                    default:
                        $tab = $this->tab(2);
                        $contentVue[] = <<<CONTENT
$tab<el-table-column prop="$fieldValue" label="$item[name]">
$tab</el-table-column>
CONTENT;
                }
            }

        }
        unset($fieldValue, $item);

        //页面顶部搜索
        $fieldDatas = [];
        foreach ($searchFields as $item) {
            $fieldValue = $item['field'];
            $tab = $this->tab(2);
            $fieldDatas[] = $tab . $fieldValue . ":''";

            if (isset($item['search']) && $item['search']) {
                if (!$item['type']) {
                    switch ($item['search']) {
                        case Service::SEARCH_TYPE_BETWEEN:
                            $item['type'] = 'dateTime';
                            break;
                    }
                }
                switch ($item['type']) {
                    case 'dateTime':
                    case 'dateTimeRange':
                        $templateContent = file_get_contents($this->getStub('dataPicker'));
                        $contentSearchVue[] = str_replace(['{%field%}', '{%name%}'], [$fieldValue, $item['name']], $templateContent);
                        break;
                    case 'checkbox':
                    case 'radio':
                    case 'select':
                        $optionContentVue = [];
                        if (!empty($item['options'])) {
                            $tab = $this->tab(2);
                            foreach ($item['options'] as $option) {
                                $optionContentVue[] = <<<CONTENT
$tab<el-option value="$option[value]" label="$option[name]"></el-option>
CONTENT;
                            }
                        }
                        if ($optionContentVue) {
                            $templateContent = file_get_contents($this->getStub('select'));
                            $contentSearchVue[] = str_replace(
                                ['{%field%}', '{%name%}', '{%content-select-option-vue%}'],
                                [$fieldValue, $item['name'], implode("\n", $optionContentVue)],
                                $templateContent
                            );
                        }
                        break;
                    default:
                        $templateContent = file_get_contents($this->getStub('input'));
                        $contentSearchVue[] = str_replace(['{%field%}', '{%name%}'], [$fieldValue, $item['name']], $templateContent);
                        break;
                }
            }
        }
        unset($item, $fieldValue);

        $descriptionContent = '';
        foreach ($tableFields as $item) {
            $tab = $this->tab(3);
            $fieldValue = $item['field'];
            if (in_array($item['from_type'], ['radio', 'select', 'checkbox', 'frameImages'])) {
                $fieldValue = $fieldValue . $this->attrPrefix;
            }

            $descriptionContent .= <<<CONTENT
$tab<el-descriptions-item label="$item[comment]">{{info.$fieldValue}}</el-descriptions-item>\n
CONTENT;
        }
        unset($item, $field, $fieldValue);

        $this->value['auth'] = Str::snake($name);
        $this->value['componentName'] = $this->value['auth'];
        $this->value['key'] = $options['key'] ?? 'id';
        $this->value['route'] = $route;
        $this->value['pathApiJs'] = $options['pathApiJs'] ?? '';
        $this->value['nameStudly'] = Str::studly($name);
        $this->value['nameCamel'] = Str::camel($name);
        $this->value['content-table-vue'] = $contentVue ? implode("\n", $contentVue) : '';
        $this->value['content-descriptions-vue'] = $descriptionContent;
        $this->value['modelName'] = $modelName;
        $this->value['from-data-content-vue'] = $fieldDatas ? "\n" . implode(",\n", $fieldDatas) . ',' : '';

        if ($contentSearchVue) {
            $templateContent = file_get_contents($this->getStub('form'));
            $this->value['content-search-vue'] = str_replace(
                ['{%content-form-vue%}'],
                [implode("\n", $contentSearchVue)],
                $templateContent);
            $this->value['className'] = 'mt16';
        }

        return parent::handle($name, $options);
    }

    /**
     * @param string $path
     * @param string $name
     * @return string
     * @author 等风来
     * @email 136327134@qq.com
     * @date 2023/4/4
     */
    protected function getFilePathName(string $path, string $name): string
    {
        $path = ltrim(str_replace('\\', '/', $path), '/');
        return $this->getBasePath($path) . $name . DS . 'index.' . $this->fileMime;
    }

    /**
     * 获取模板内容
     * @param string $type
     * @return string
     * @author 等风来
     * @email 136327134@qq.com
     * @date 2023/4/1
     */
    protected function getStub(string $type = 'index')
    {
        $pagesPath = __DIR__ . DS . 'stubs' . DS . 'view' . DS . 'pages' . DS . 'crud' . DS;

        $stubs = [
            'index' => $pagesPath . 'index.stub',
            'image' => $pagesPath . 'image.stub',
            'images' => $pagesPath . 'images.stub',
            'input' => $pagesPath . 'input.stub',
            'form' => $pagesPath . 'form.stub',
            'select' => $pagesPath . 'select.stub',
            'dataPicker' => $pagesPath . 'date-picker.stub',
        ];

        return $type ? $stubs[$type] : $stubs['index'];
    }
}
