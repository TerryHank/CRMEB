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

use think\helper\Str;

/**
 * 创建Controller
 * Class Controller
 * @author 等风来
 * @email 136327134@qq.com
 * @date 2023/3/13
 * @package crmeb\servives\crud
 */
class Controller extends Make
{

    /**
     * @var string
     */
    protected $name = 'controller';

    /**
     * @return string
     * @author 等风来
     * @email 136327134@qq.com
     * @date 2023/4/4
     */
    protected function setBaseDir(): string
    {
        return 'app' . DS . 'adminapi' . DS . 'controller' . DS . 'crud';
    }

    /**
     * @return Controller
     * @author 等风来
     * @email 136327134@qq.com
     * @date 2023/3/13
     */
    public function handle(string $name, array $options = [])
    {
        $path = $options['path'] ?? '';
        $field = $options['field'] ?? [];
        $hasOneFields = $options['hasOneField'] ?? [];

        $contentPhp = '';
        $var = ["{%date%}", '{%validateName%}', '{%field-php%}', '{%field%}', '{%with%}', '{%other-php%}'];
        $fieldPhp = [$this->value['date'], $options['validateName'] ?? ''];
        $action = ['index', 'create', 'save', 'edit', 'update', 'delete', 'read'];

        if ($field) {
            $fieldStr = '';
            foreach ($field as $k) {
                $fieldStr .= $this->tab(3) . "['$k', ''],\n";
            }
            $fieldPhp[] = $fieldStr;
        } else {
            $fieldPhp[] = '';
        }

        foreach ($action as $item) {
            [$class, $stub] = $this->getStubContent($name, $item);
            //搜索替换控制器中代码
            if ($item === 'index') {
                $str = $this->getSearchPhpContent($options['searchField'] ?? []);
                $stub = $str ? str_replace(['{%field-php%}'], [$str], $stub) : '';
                $contentPhp .= $stub . "\r\n";
            } else {
                $contentPhp .= $stub . "\r\n";
            }
        }
        unset($item);

        $otherContent = '';
        $select = [];
        foreach ($options['columnField'] ?? [] as $item) {
            //处理查询字段
            if (in_array($item['type'], ['radio', 'select', 'checkbox'])) {
                if ('checkbox' == $item['type']) {
                    if (!$otherContent) {
                        $otherContent .= "\n";
                    }
                    $otherContent .= $this->tab(2) . '$data[\'' . $item['field'] . '\'] = json_encode($data[\'' . $item['field'] . "']);\n";
                }
                $select[] = $item['field'] . ' as ' . $item['field'] . $this->attrPrefix;
            }
        }
        unset($item);

        $fieldPhp[] = $select ? '\'*\',\'' . implode('\',\'', $select) . '\'' : '*';

        $with = [];
        foreach ($hasOneFields as $item) {
            if (isset($item['hasOne'])) {
                [$modelName, $foreignKey] = is_array($item['hasOne']) ? $item['hasOne'] : [$item['hasOne'], 'id'];
                $modelName = Model::getHasOneNamePases($modelName);
                if (!$modelName) {
                    continue;
                }
                $with[] = "'" . Str::camel($item['field']) . 'HasOne' . "'";
            }
        }
        unset($item);

        $fieldPhp[] = $with ? implode(',', $with) : '[]';

        $fieldPhp[] = $otherContent;

        if ($var && $fieldPhp) {
            $contentPhp = str_replace($var, $fieldPhp, $contentPhp);
        }

        [$className, $contentController] = $this->getStubContent($name, 'controller');

        $this->value['modelName'] = $options['modelName'] ?? $name;
        $this->value['nameCamel'] = Str::studly($name);
        $this->value['name'] = $className;
        $this->value['path'] = $this->getfolderPath($path);
        $this->value['content-php'] = $contentPhp;
        $this->value['use-php'] = "use " . str_replace('/', '\\', $options['usePath']) . "Services;\n";

        $contentStr = str_replace($this->var, $this->value, $contentController);

        $filePath = $this->getFilePathName($path, $this->value['nameCamel']);
        $this->usePath = $this->value['path'];
        $this->setPathname($filePath);
        $this->setContent($contentStr);
        return $this;
    }

    /**
     * 获取控制器中搜索内容
     * @param array $fields
     * @return array|string|string[]
     * @author 等风来
     * @email 136327134@qq.com
     * @date 2023/8/3
     */
    protected function getSearchPhpContent(array $fields)
    {
        $fieldStr = '';
        foreach ($fields as $i => $item) {
            if (!empty($item['search'])) {
                if (in_array($item['search'], [Service::SEARCH_TYPE_BETWEEN])) {
                    $default = '[]';
                } else {
                    $default = "''";
                }
                $fieldStr .= $this->tab(3) . "['$item[field]', $default]," . ((count($fields) - 1) == $i ? "" : "\n");
            }
        }

        return $fieldStr;
    }

    /**
     * 返回模板路径
     * @param string $type
     * @return mixed|string|string[]
     * @author 等风来
     * @email 136327134@qq.com
     * @date 2023/3/13
     */
    protected function getStub(string $type = 'controller')
    {
        $controllerPath = __DIR__ . DS . 'stubs' . DS . 'controller' . DS;

        $stubs = [
            'index' => $controllerPath . 'index.stub',
            'create' => $controllerPath . 'create.stub',
            'save' => $controllerPath . 'save.stub',
            'edit' => $controllerPath . 'edit.stub',
            'update' => $controllerPath . 'update.stub',
            'delete' => $controllerPath . 'delete.stub',
            'read' => $controllerPath . 'read.stub',
            'controller' => $controllerPath . 'crudController.stub',
        ];

        return $type ? $stubs[$type] : $stubs;
    }

    /**
     * @param string $path
     * @param string $name
     * @return string
     * @author 等风来
     * @email 136327134@qq.com
     * @date 2023/3/13
     */
    protected function getFilePathName(string $path, string $name): string
    {
        $path = str_replace(['app\\', 'app/'], '', $path);

        $path = ltrim(str_replace('\\', '/', $path), '/');

        return $this->getBasePath($path) . $name . '.' . $this->fileMime;
    }
}
