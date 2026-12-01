<?php
/**
 * ===========================================================================
 * Veitool 快捷开发框架系统
 * Author: Niaho 26843818@qq.com
 * Copyright (c)2019-2026 www.veitool.com All rights reserved.
 * Licensed: 这不是一个自由软件，不允许对程序代码以任何形式任何目的的再发行
 * ---------------------------------------------------------------------------
 */
namespace app\model\system;

use app\model\Base;

/**
 *【短信模型】
 */
class SystemSms extends Base
{
    /**
     * 启用软删除操作
     */
    use \think\model\concern\SoftDelete; /**/

    /**
     *定义主键
     * @var string 
     */
    protected $pk = 'id';

    /**
     * 短信记录（分页）
     * @param   array         $where   查询条件
     * @param   string        $fields  查询字段
     * @param   array|string  $order   查询排序
     * @param   int           $limit   查询条数
     * @return  object
     */
    public function listQuery(array $where = [], string $fields = '*', array|string $order = ['id'=>'desc'], int $limit = 0)
    {
        $d = request()->get('', '', 'strip_sql');
        $kw = $d['kw'] ?? '';
        $fds = ['mobile','message','creator','code'];
        $field = isset($d['fields']) && isset($fds[$d['fields']]) ? $d['fields'] : -1;
        if($kw != ''){
            if($field > -1){
                $where[] = $field == 1 ? [$fds[$field],'LIKE', '%'.$kw.'%'] : [$fds[$field],'=',$kw];
            }else{
                $where[] = [implode('|',$fds),'LIKE', '%'.$kw.'%'];
            }
        }
        if(isset($d['sotime']) && strpos($d['sotime'],' - ') !== false){
            $t = explode(' - ',$d['sotime']);
            $where[] = ['add_time','>=',strtotime($t[0]." 00:00:00")];
            $where[] = ['add_time','<=',strtotime($t[1]." 23:59:59")];
        }
        $limit = $limit > 0 ? $limit : (isset($d['limit']) ? intval($d['limit']) : 10);
        return $this->where($where)->order($order)->field($fields)->paginate($limit);
    }

}