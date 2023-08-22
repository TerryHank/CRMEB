<template>
  <div class="setUp">
    <template>
      <el-tabs v-model="tabVal" @tab-click="onClickTab">
        <el-tab-pane label="内容设置" name="0"></el-tab-pane>
        <el-tab-pane label="样式设置" name="1"></el-tab-pane>
      </el-tabs>
    </template>
  </div>
</template>

<script>
export default {
  name: 'c_set_up',
  props: {
    configObj: {
      type: Object,
    },
    configNme: {
      type: String,
    },
  },
  data() {
    return {
      defaults: {},
      configData: {},
      tabVal: 0,
    };
  },
  watch: {
    configObj: {
      handler(nVal, oVal) {
        this.$nextTick((e) => {
          this.defaults = nVal;
          this.configData = nVal[this.configNme];
          this.tabVal = this.configData.tabVal + '';
        });
      },
      deep: true,
    },
  },
  mounted() {
    this.$nextTick(() => {
      this.defaults = this.configObj;
      // this.configData = this.configObj[this.configNme];
    });
  },
  methods: {
    onClickTab(e) {
      console.log(e.index)
      this.configData.tabVal = e.index
    },
  },
};
</script>

<style scoped lang="stylus">
.setUp /deep/.ivu-tabs-nav-scroll{
    padding 0 30px;
}
.setUp /deep/.ivu-tabs-nav .ivu-tabs-tab{
    padding: 8px 45px;
}
</style>
