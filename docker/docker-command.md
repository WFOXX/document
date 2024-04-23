一、docker镜像命令
-
1.docker pull 仓库名:标签
-
示例：docker pull ubuntu:12.04

作用：从仓库获取所需要的镜像,没有则指定标签默认为latest

2.docker images
-
作用：显示本地已有的镜像

3.docker run -t -i -v 本地目录|文件路径:容器内的路径 -p 本地端口:容器端口 --name 容器名 --link 容器名称:别名 仓库名:标签
-
示例：docker run -t -i -v $PWD:/var/www -p 5000:5000 --name ubuntu --link db:db ubuntu:12.04

作用：启动容器

-t：让Docker分配一个伪终端（pseudo-tty）并绑定到容器的标准输入上

-i：让容器的标准输入保持打开

-v：创建一个数据卷并挂载到容器里

-p：指定端口映射,可以指定多个

--name：为容器自定义命名

--link：让容器之间安全的进行交互

4.docker commit -m "xx" -a "xx" 需要复制的容器ID 新仓库名:新标签
-
示例：docker commit -m "Added json gem" -a "Docker" 0b2616b0e5a8 ubuntu:12.04-v2

作用：提交更新后的副本 

-m：指定提交的说明信息

-a：指定更新的用户信息

5.docker build -t="仓库名:标签" Dockerfile文件路径
-
示例：docker build -t="ubuntu:12.04-v2" .

作用：构建镜像

6.docker tag 镜像ID 仓库名:标签
-
示例：docker tag 5db5f8471261 ubuntu:12.04-v3

作用：修改镜像的标签

7.docker push 仓库名:标签
-
示例：docker push ubuntu:12.04-v3

作用：上传镜像

8.docker port nostalgic_morse 容器端口
-
示例：docker port nostalgic_morse 5000

作用：查看映射端口配置


