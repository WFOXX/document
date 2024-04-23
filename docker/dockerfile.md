一、利用 Dockerfile 来创建镜像
-
1.FROM 仓库名:标签
-
示例：FROM ubuntu 或 FROM ubuntu:12.04

作用：指定 Docker 基础镜像,可以指定多个FORM

2.MAINTAINER 维护者信息
-

作用：指定维护者信息

3.RUN 命令
-
示例：RUN /bin/bash 或 RUN ["/bin/bash", "-c", "echo hello"]

作用：在创建中运行的命令

4.CMD ["executable","param1","param2"]
-
示例：CMD ["executable", "/bin/bash", "-c"]

作用：指定启动容器时执行的命令,每个Dockerfile只能有一条 CMD 命令,如果用户启动容器时候指定了运行的命令，则会覆盖掉 CMD 指定的命令

5.EXPOSE 端口
-
作用：告诉 Docker 服务端容器暴露的端口号,供互联系统使用

6.ENV 环境变量 变量值
-
示例：ENV PG_MAJOR 9.3

作用：指定一个环境变量,会被后续 RUN 指令使用,并在容器运行时保持

7.ADD 本地文件路径 镜像路径
-
作用：复制指定的文件到容器中。可以是Dockerfile所在目录的一个相对路径;也可以是一个URL;还可以是一个tar文件（自动解压为目录）

8.COPY 本地文件路径 镜像路径
-
作用：复制本地主机的文件（为 Dockerfile 所在目录的相对路径）到容器中

9.VOLUME
-
作用：创建一个可以从本地主机或其他容器挂载的挂载点,一般用来存放数据库和需要保持的数据等

示例代码：

FROM ubuntu:14.04

MAINTAINER Docker Newbee <newbee@docker.com>

RUN apt-get -qq update

RUN apt-get -qqy install ruby ruby-dev

RUN gem install sinatra