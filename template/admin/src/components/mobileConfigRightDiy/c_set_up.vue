<template>
  <div class="setUp">
    <!-- <template>
      <el-tabs v-model="tabVal" @tab-click="onClickTab">
        <el-tab-pane label="内容设置" name="0"></el-tab-pane>
        <el-tab-pane label="样式设置" name="1"></el-tab-pane>
      </el-tabs>
    </template> -->
    {{ configObj.tabVal }}
    <div class="tab">
      <div class="item" :class="{ on: tabVal == 0 }" @click="onClickTab(0)">内容</div>
      <div class="item" :class="{ on: tabVal == 1 }" @click="onClickTab(1)">样式</div>
    </div>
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
      this.configData.tabVal = e;
    },
  },
};
</script>

<style scoped lang="scss">
.setUp {
  margin-bottom: 16px;
}
.tab {
  display: flex;
  align-items: center;
  justify-content: center;
  margin: 0 auto;
  background: #f2f2f2;
  font-size: 14px;
  border-radius: 20px;
  height: 26px;
  width: 100%;
  .item {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 50%;
    padding: 5px 10px;
    cursor: pointer;
  }
  .item.on {
    background-color: var(--prev-color-primary);
    color: #fff;
    border-radius: 20px;
    font-weight: 500;
  }
}
.setUp /deep/.ivu-tabs-nav-scroll {
  padding: 0 30px;
}
.setUp /deep/.ivu-tabs-nav .ivu-tabs-tab {
  padding: 8px 45px;
}
</style>
