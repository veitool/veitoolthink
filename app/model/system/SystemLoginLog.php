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
 *【登录日志】
 */
class SystemLoginLog extends Base
{
    /**
     *定义主键
     * @var string 
     */
    protected $pk = 'logid';

    /**
     * 获取日志（分页）
     * @param   array         $where   查询条件
     * @param   string        $fields  查询字段(如有"|"分隔时后部分为排除字段)
     * @param   array|string  $order   查询排序
     * @param   int           $limit   查询条数
     * @return object
     */
    public function listQuery(array $where = [], string $fields = '*', array|string $order = ['logid'=>'desc'], int $limit = 0)
    {
        $d = request()->get('', '', 'strip_sql');
        $kw = $d['kw'] ?? '';
        $fds = ['username','loginip','password','agent'];
        $field = isset($d['fields']) && isset($fds[$d['fields']]) ? $d['fields'] : -1;
        if($kw != ''){
            if($field > -1){
                $where[] = $field > 1 ? [$fds[$field],'LIKE', '%'.$kw.'%'] : [$fds[$field],'=',$kw];
            }else{
                $where[] = [implode('|',$fds),'LIKE', '%'.$kw.'%'];
            }
        }
        if(isset($d['sotime']) && strpos($d['sotime'],' - ') !== false){
            $t = explode(' - ',$d['sotime']);
            $where[] = ['logintime','>=',strtotime($t[0]." 00:00:00")];
            $where[] = ['logintime','<=',strtotime($t[1]." 23:59:59")];
        }
        if(isset($d['admin']) && is_numeric($d['admin'])) $where[] = ['admin','=',$d['admin']];
        if(isset($d['message']) && $d['message']) $where[] = ['message','LIKE','%'.$d['message'].'%'];
        $limit = $limit > 0 ? $limit : (isset($d['limit']) ? intval($d['limit']) : 10);
        $fields = explode('|',$fields);
        return $this->where($where)->order($order)->field($fields[0])->withoutField($fields[1] ?? '')->paginate($limit);
    }

    /**
     * 创建登录日志
     * @param   string  $u  帐号
     * @param   string  $p  密码
     * @param   string  $s  秘钥
     * @param   string  $m  提示
     * @param   int     $h  类型 0后台 1会员 2门店 3终端
     * @return  mixed
     */
    public static function add(string $u, string $p, string $s, string $m = '成功', int $h = 0)
    {
        $p = set_password($p, $s);
        $a = substr(vhtmlspecialchars(strip_sql(request()->header('user-agent'))),0,200);
        $d = ['username' => $u, 'password' => $p, 'passsalt' => $s, 'admin' => $h, 'loginip' => request()->ip(), 'logintime' => time(), 'message' => $m, 'agent' => $a];
        return self::create($d);
    }

}