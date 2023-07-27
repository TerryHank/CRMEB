<template>
  <div>
    <el-card :bordered="false" shadow="never" :body-style="{ padding: '0 20px 20px' }">
      <el-tabs v-model="signFrom.type" @tab-click="onClickTab" class="mb10">
        <el-tab-pane :label="item.name" :name="item.type" v-for="(item, index) in tabList" :key="index" />
      </el-tabs>
      <el-button type="primary">添加</el-button>
      <el-table
          :data="tableData"
          ref="table"
          class="mt16"
          :loading="loading"
          highlight-current-row
          no-userFrom-text="暂无数据"
          no-filtered-userFrom-text="暂无筛选结果"
      >
        <el-table-column label="编号" width="80">
          <template slot-scope="scope">
            <span>{{ scope.row.id }}</span>
          </template>
        </el-table-column>
        <el-table-column label="第几天" min-width="80">
          <template slot-scope="scope">
            <span>{{ scope.row.day }}</span>
          </template>
        </el-table-column>
        <el-table-column label="获取积分" min-width="80">
          <template slot-scope="scope">
            <span>{{ scope.row.sign_num }}</span>
          </template>
        </el-table-column>
      </el-table>
      <div class="acea-row row-right page">
        <pagination
            v-if="total"
            :total="total"
            :page.sync="signFrom.page"
            :limit.sync="signFrom.limit"
            @pagination="pageChange"
        />
      </div>
    </el-card>
  </div>
</template>
<script>
export default {
  name:'',
  data(){
    return {
      signFrom:{
        type:'',
        page:1,
        limit:20
      },
      tabList: [
        { type: '', name: '全部' },
        { type: 'wechat', name: '微信公众号' },
        { type: 'routine', name: '微信小程序' },
        { type: 'h5', name: 'H5' },
        { type: 'pc', name: 'PC' },
        { type: 'app', name: 'APP' },
      ],
      total:0,
      tableData:[],
      loading:false
    }
  },
  mounted(){

  },
  methods:{
    onClickTab() {
      this.signFrom.page = 1;
      this.getList();
    },
    getList(){

    },
    pageChange(val){
      this.signFrom.page = 1;
      this.getList();
    }
  }
}
</script>
<style scoped lang="stylus">
/deep/ .el-tabs__item {
  height: 54px !important;
  line-height: 54px !important;
}
</style>
