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
use think\facade\Db;

/**
 *【管理员模型】
 */
class SystemManager extends Base
{
    /**
     * 启用软删除操作
     */
    use \think\model\concern\SoftDelete; /**/

    /**
     *定义主键
     * @var string 
     */
    protected $pk = 'userid';

    /**
     * 管理员列表（分页）
     * @param   array         $where   查询条件
     * @param   string        $fields  查询字段(如有"|"分隔时后部分为排除字段)
     * @param   array|string  $order   查询排序
     * @param   int           $limit   查询条数
     * @return object
     */
    public function listQuery(array $where = [], string $fields = '*', array|string $order = ['userid'=>'asc'], int $limit = 0)
    {
        $d = request()->get('', '', 'strip_sql');
        $kw = $d['kw'] ?? '';
        $fds = ['username','truename','mobile','loginip'];
        $field = isset($d['fields']) && isset($fds[$d['fields']]) ? $d['fields'] : -1;
        if($kw != ''){
            if($field > -1){
                $where[] = [$fds[$field],'=',$kw];
            }else{
                $where[] = [implode('|',$fds),'LIKE', '%'.$kw.'%'];
            }
        }
        if(isset($d['sotime']) && strpos($d['sotime'],' - ') !== false){
            $t = explode(' - ',$d['sotime']);
            $where[] = ['logintime','>=',strtotime($t[0]." 00:00:00")];
            $where[] = ['logintime','<=',strtotime($t[1]." 23:59:59")];
        }
        $roleid = isset($d['roleid']) ? intval($d['roleid']) : 0;
        $areaid = isset($d['areaid']) ? intval($d['areaid']) : 0;
        if($roleid) $where[] = Db::raw("FIND_IN_SET($roleid, roleids)");
        if($areaid) $where[] = [Db::raw("CONCAT(areaid,',')"), 'LIKE', $areaid.',%'];
        if(isset($d['groupid']) && is_numeric($d['groupid'])) $where[] = ['groupid','IN', SystemOrgan::getChild($d['groupid'])];
        if(isset($d['state']) && is_numeric($d['state'])) $where[] = ['state','=',$d['state']];
        $limit = $limit > 0 ? $limit : (isset($d['limit']) ? intval($d['limit']) : 10);
        $fields = explode('|',$fields);
        return $this->where($where)->order($order)->field($fields[0])->withoutField($fields[1] ?? '')->paginate($limit);
    }

}