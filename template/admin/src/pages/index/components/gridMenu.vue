<template>
  <el-row :gutter="24" class="dashboard-console-grid">
    <el-col v-bind="grid" class="ivu-mb" v-auth="['admin-user-user-index']">
      <el-card shadow="never">
        <router-link :to="{ path: $routeProStr + '/user/list' }">
          <i class="iconfont iconleijiyonghu" style="color:#69c0ff;"></i>
          <p>用户管理</p>
        </router-link>
      </el-card>
    </el-col>
    <el-col v-bind="grid" class="ivu-mb" v-auth="['setting-system-config']">
      <el-card shadow="never">
        <router-link :to="{ path: $routeProStr + '/setting/system_config' }">
          <i class="iconfont iconshezhi" style="color:#95de64;"></i>
          <p>系统设置</p>
        </router-link>
      </el-card>
    </el-col>
    <el-col v-bind="grid" class="ivu-mb" v-auth="['admin-store-storeProuduct-index']">
      <el-card shadow="never">
        <router-link :to="{ path: $routeProStr + '/product/product_list' }">
          <i class="iconfont iconshangpinxinxi" style="color:#ff9c6e;"></i>
          <p>商品</p>
        </router-link>
      </el-card>
    </el-col>
    <el-col v-bind="grid" class="ivu-mb" v-auth="['admin-order-storeOrder-index']">
      <el-card shadow="never">
        <router-link :to="{ path: $routeProStr + '/order/list' }">
          <i class="iconfont iconfenpeidingdanjine" style="color:#b37feb;"></i>
          <p>订单管理</p>
        </router-link>
      </el-card>
    </el-col>
    <el-col v-bind="grid" class="ivu-mb" v-auth="['setting-sms']">
      <el-card shadow="never">
        <router-link :to="{ path: $routeProStr + '/setting/sms/sms_config/index' }">
          <i class="iconfont icons-kefu" style="color:#ffd666;"></i>
          <p>短信配置</p>
        </router-link>
      </el-card>
    </el-col>
    <el-col v-bind="grid" class="ivu-mb" v-auth="['cms-article-index']">
      <el-card shadow="never">
        <router-link :to="{ path: $routeProStr + '/cms/article/index' }">
          <i class="iconfont iconwenzhangliebiao1" style="color:#5cdbd3;"></i>
          <p>文章管理</p>
        </router-link>
      </el-card>
    </el-col>
    <el-col v-bind="grid" class="ivu-mb" v-auth="['agent-agent-manage']">
      <el-card shadow="never">
        <router-link :to="{ path: $routeProStr + '/agent/agent_manage/index' }">
          <i class="iconfont iconkanjia1" style="color:#ff85c0;"></i>
          <p>分销管理</p>
        </router-link>
      </el-card>
    </el-col>
    <el-col v-bind="grid" class="ivu-mb" v-auth="['marketing-store_coupon-index']">
      <el-card shadow="never">
        <router-link :to="{ path: $routeProStr + '/marketing/store_coupon_issue/index' }">
          <i class="iconfont iconyouhuiquan1" style="color:#ffc069;"></i>
          <p>优惠券</p>
        </router-link>
      </el-card>
    </el-col>
  </el-row>
</template>
<script>
export default {
  data() {
    return {
      grid: {
        xl: 3,
        lg: 3,
        md: 6,
        sm: 8,
        xs: 8,
      },
    };
  },
};
</script>
<style lang="less">
.dashboard-console-grid {
  text-align: center;
  .ivu-card-body {
    padding: 0;
  }
  i {
    font-size: 32px;
  }
  a {
    display: block;
    color: inherit;
    padding: 16px;
  }
  p {
    margin-top: 8px;
  }
}
</style>
