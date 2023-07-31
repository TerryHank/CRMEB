<?php

namespace app\services\system;

use app\dao\system\SystemSignRewardDao;
use app\services\BaseServices;
use crmeb\services\FormBuilder as Form;
use think\facade\Route as Url;

/**
 * @author: 吴汐
 * @email: 442384644@qq.com
 * @date: 2023/7/28
 */
class SystemSignRewardServices extends BaseServices
{
    /**
     * @param SystemSignRewardDao $dao
     */
    public function __construct(SystemSignRewardDao $dao)
    {
        $this->dao = $dao;
    }

    /**
     * 签到奖励列表
     * @param int $type
     * @return array
     * @throws \ReflectionException
     * @throws \think\db\exception\DataNotFoundException
     * @throws \think\db\exception\DbException
     * @throws \think\db\exception\ModelNotFoundException
     * @author: 吴汐
     * @email: 442384644@qq.com
     * @date: 2023/7/31
     */
    public function getList($type = 0)
    {
        [$page, $limit] = $this->getPageValue();
        $list = $this->dao->selectList(['type' => $type], '*', $page, $limit,'days');
        $count = $this->dao->count(['type' => $type]);
        return compact('list', 'count');
    }

    /**
     * 新增修改签到奖励表单
     * @param int $id
     * @param int $type
     * @return array
     * @throws \FormBuilder\Exception\FormBuilderException
     * @throws \think\db\exception\DataNotFoundException
     * @throws \think\db\exception\DbException
     * @throws \think\db\exception\ModelNotFoundException
     * @author: 吴汐
     * @email: 442384644@qq.com
     * @date: 2023/7/31
     */
    public function rewardsForm($id = 0, $type = 0)
    {
        $info = $this->dao->get($id);
        $field[] = Form::radio('type', '奖励类型', (int)($info['type'] ?? $type))->options([['label' => '连续签到奖励', 'value' => 0], ['label' => '累计签到奖励', 'value' => 1]]);
        $field[] = Form::number('days', '签到天数', (int)($info['days'] ?? 0));
        $field[] = Form::number('point', '积分', (int)($info['point'] ?? 0));
        $field[] = Form::number('exp', '经验', (int)($info['exp'] ?? 0));
        return create_form('添加签到奖励', $field, Url::buildUrl('/marketing/sign/save_rewards/' . $id), 'POST');
    }

    /**
     * 保存签到奖励
     * @param $id
     * @param $data
     * @return bool
     * @author: 吴汐
     * @email: 442384644@qq.com
     * @date: 2023/7/31
     */
    public function saveRewards($id, $data)
    {
        if ($id) {
            $this->dao->update($id,$data);
        } else {
            $this->dao->save($data);
        }
        return true;
    }
}