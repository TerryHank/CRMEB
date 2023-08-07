<template>
  <div class="iconBox">
    <el-input
      v-model="iconVal"
      placeholder="输入关键词搜索,注意全是英文"
      clearable
      style="width: 300px"
      @change="upIcon(iconVal)"
      ref="search"
    />
    <div class="trees-coadd">
      <div class="scollhide">
        <div class="trees">
          <ul class="list-inline">
            <li class="icons-item" v-for="(item, i) in list" :key="i">
              <i :class="'el-icon-' + item" class="f-s-24" @click="iconChange(item)"></i>
            </li>
          </ul>
        </div>
      </div>
    </div>
  </div>
</template>

<script>
export default {
  name: 'index',
  data() {
    return {
      iconVal: '',
      modals2: false,
      list: [],
      search: [
        'platform-eleme',
        'eleme',
        'delete-solid',
        'delete',
        's-tools',
        'setting',
        'user-solid',
        'user',
        'phone',
        'phone-outline',
        'more',
        'more-outline',
        'star-on',
        'star-off',
        's-goods',
        'goods',
        'warning',
        'warning-outline',
        'question',
        'info',
        'remove',
        'circle-plus',
        'success',
        'error',
        'zoom-in',
        'zoom-out',
        'remove-outline',
        'circle-plus-outline',
        'circle-check',
        'circle-close',
        's-help',
        'help',
        'minus',
        'plus',
        'check',
        'close',
        'picture',
        'picture-outline',
        'picture-outline-round',
        'upload',
        'upload2',
        'download',
        'camera-solid',
        'camera',
        'video-camera-solid',
        'video-camera',
        'message-solid',
        'bell',
        's-cooperation',
        's-order',
        's-platform',
        's-fold',
        's-unfold',
        's-operation',
        's-promotion',
        's-home',
        's-release',
        's-ticket',
        's-management',
        's-open',
        's-shop',
        's-marketing',
        's-flag',
        's-comment',
        's-finance',
        's-claim',
        's-custom',
        's-opportunity',
        's-data',
        's-check',
        's-grid',
        'menu',
        'share',
        'd-caret',
        'caret-left',
        'caret-right',
        'caret-bottom',
        'caret-top',
        'bottom-left',
        'bottom-right',
        'back',
        'right',
        'bottom',
        'top',
        'top-left',
        'top-right',
        'arrow-left',
        'arrow-right',
        'arrow-down',
        'arrow-up',
        'd-arrow-left',
        'd-arrow-right',
        'video-pause',
        'video-play',
        'refresh',
        'refresh-right',
        'refresh-left',
        'finished',
        'sort',
        'category-up',
        'category-down',
        'rank',
        'loading',
        'view',
        'c-scale-to-original',
        'date',
        'edit',
        'edit-outline',
        'folder',
        'folder-opened',
        'folder-add',
        'folder-remove',
        'folder-delete',
        'folder-checked',
        'tickets',
        'document-remove',
        'document-delete',
        'document-copy',
        'document-checked',
        'document',
        'document-add',
        'printer',
        'paperclip',
        'takeaway-box',
        'search',
        'monitor',
        'attract',
        'mobile',
        'scissors',
        'umbrella',
        'headset',
        'brush',
        'mouse',
        'coordinate',
        'magic-stick',
        'reading',
        'data-line',
        'data-board',
        'pie-chart',
        'data-analysis',
        'collection-tag',
        'film',
        'suitcase',
        'suitcase-1',
        'receiving',
        'collection',
        'files',
        'notebook-1',
        'notebook-2',
        'toilet-paper',
        'office-building',
        'school',
        'table-lamp',
        'house',
        'no-smoking',
        'smoking',
        'shopping-cart-full',
        'shopping-cart-1',
        'shopping-cart-2',
        'shopping-bag-1',
        'shopping-bag-2',
        'sold-out',
        'sell',
        'present',
        'box',
        'bank-card',
        'money',
        'coin',
        'wallet',
        'discount',
        'price-tag',
        'news',
        'guide',
        'male',
        'female',
        'thumb',
        'cpu',
        'link',
        'connection',
        'open',
        'turn-off',
        'set-up',
        'chat-round',
        'chat-line-round',
        'chat-square',
        'chat-dot-round',
        'chat-dot-square',
        'chat-line-square',
        'message',
        'postcard',
        'position',
        'turn-off-microphone',
        'microphone',
        'close-notification',
        'bangzhu',
        'time',
        'odometer',
        'crop',
        'aim',
        'switch-button',
        'full-screen',
        'copy-document',
        'mic',
        'stopwatch',
        'medal-1',
        'medal',
        'trophy',
        'trophy-1',
        'first-aid-kit',
        'discover',
        'place',
        'location',
        'location-outline',
        'location-information',
        'add-location',
        'delete-location',
        'map-location',
        'alarm-clock',
        'timer',
        'watch-1',
        'watch',
        'lock',
        'unlock',
        'key',
        'service',
        'mobile-phone',
        'bicycle',
        'truck',
        'ship',
        'basketball',
        'football',
        'soccer',
        'baseball',
        'wind-power',
        'light-rain',
        'lightning',
        'heavy-rain',
        'sunrise',
        'sunrise-1',
        'sunset',
        'sunny',
        'cloudy',
        'partly-cloudy',
        'cloudy-and-sunny',
        'moon',
        'moon-night',
        'dish',
        'dish-1',
        'food',
        'chicken',
        'fork-spoon',
        'knife-fork',
        'burger',
        'tableware',
        'sugar',
        'dessert',
        'ice-cream',
        'hot-water',
        'water-cup',
        'coffee-cup',
        'cold-drink',
        'goblet',
        'goblet-full',
        'goblet-square',
        'goblet-square-full',
        'refrigerator',
        'grape',
        'watermelon',
        'cherry',
        'apple',
        'pear',
        'orange',
        'coffee',
        'ice-tea',
        'ice-drink',
        'milk-tea',
        'potato-strips',
        'lollipop',
        'ice-cream-square',
        'ice-cream-round',
      ],
    };
  },
  methods: {
    // 搜索
    upIcon(n) {
      let arrs = [];
      for (var i = 0; i < this.search.length; i++) {
        if (this.search[i].type.indexOf(n) !== -1) {
          arrs.push(this.search[i]);
          this.list = arrs;
        }
      }
    },
    iconChange(n) {
      if (this.$route.query.fodder === 'icon') {
        /* eslint-disable */
        form_create_helper.set('icon', n);
        form_create_helper.close('icon');
      }
    },
  },
};
</script>

<style scoped lang="stylus">
.f-s-24
  font-size 24px
.iconBox
    background #fff

.icons-item
    float: left;
    margin: 6px 6px 6px 0;
    width: 53px;
    text-align: center;
    list-style: none;
    cursor: pointer;
    height: 50px;
    color: #5c6b77;
    transition: all .2s ease;
    position: relative;
    padding-top: 10px;

    >>> .ivu-icon
        font-size: 32px !important;

.trees-coadd
    width: 100%;
    height: 500px;
    border-radius: 4px;
    overflow: hidden;

.scollhide
    width: 100%;
    height: 100%;
    overflow: auto;
    margin-left: 18px;
    padding: 10px 0 10px 0;
    box-sizing: border-box;

    .content
        font-size 12px

    .time
        font-size 12px
        color: #2d8cf0
</style>
